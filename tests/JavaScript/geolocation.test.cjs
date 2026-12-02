const { test } = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const vm = require('node:vm');

const page = readFileSync(new URL('../../resources/views/welcome.blade.php', `file://${__filename}`), 'utf8');
const locationCode = page.slice(page.indexOf('    function locationAccessError()'), page.indexOf('    function setMapCurrent('));

function browser({ secure = true, supported = true } = {}) {
  const elements = new Map();
  const requests = [];
  const timers = new Map();
  const context = vm.createContext({
    window: { isSecureContext: secure },
    navigator: supported ? { geolocation: { getCurrentPosition: (...args) => requests.push(args) } } : {},
    $: (id) => {
      if (!elements.has(id)) elements.set(id, { textContent: '', disabled: false, setAttribute() {} });
      return elements.get(id);
    },
    setTimeout: (callback) => { const id = Symbol(); timers.set(id, callback); return id; },
    clearTimeout: (id) => timers.delete(id),
    updateLocationDisplay() {}, updateUploadSubmit() {}, updateReplySubmit() {}, renderRecentSightings() {},
  });
  vm.runInContext(`let currentLocation = null; let locationRequestPending = false;
    function setLocation(position) { currentLocation = position; }
    ${locationCode}`, context);
  return { context, elements, requests, timers, run: (code) => vm.runInContext(code, context) };
}

test('HTTP mobile access explains HTTPS without requesting GPS', () => {
  const b = browser({ secure: false });
  b.run('requestCurrentLocation()');
  assert.equal(b.requests.length, 0);
  assert.match(b.elements.get('#gpsStatus').textContent, /requires HTTPS/);
  assert.match(b.elements.get('#replyGpsStatus').textContent, /requires HTTPS/);
});

test('unsupported browsers show a recovery message', () => {
  const b = browser({ supported: false });
  b.run('requestCurrentLocation()');
  assert.match(b.elements.get('#gpsStatus').textContent, /Chrome or Safari/);
});

test('permission denial clears loading and offers settings instructions', () => {
  const b = browser();
  b.run('requestCurrentLocation(); requestCurrentLocation()');
  assert.equal(b.requests.length, 1);
  assert.equal(b.elements.get('#gpsButton').disabled, true);
  b.requests[0][1]({ code: 1 });
  assert.equal(b.elements.get('#gpsButton').disabled, false);
  assert.match(b.elements.get('#gpsStatus').textContent, /browser settings/);
  assert.equal(b.timers.size, 0);
});

test('an unanswered request times out and a retry ignores late callbacks', () => {
  const b = browser();
  b.run('requestCurrentLocation()');
  [...b.timers.values()][0]();
  assert.match(b.elements.get('#gpsStatus').textContent, /timed out/);
  assert.equal(b.elements.get('#replyGpsButton').disabled, false);
  b.run('requestCurrentLocation()');
  b.requests[0][0]({ stale: true });
  assert.equal(b.run('currentLocation'), null);
  const position = { coords: { latitude: 8.9, longitude: 125.5 } };
  b.requests[1][0](position);
  assert.equal(b.run('currentLocation'), position);
  assert.equal(b.run('locationRequestPending'), false);
  assert.equal(b.timers.size, 0);
});

test('unavailable GPS and synchronous browser failures allow retry', () => {
  const b = browser();
  b.run('requestCurrentLocation()');
  b.requests[0][1]({ code: 2 });
  assert.match(b.elements.get('#gpsStatus').textContent, /Location Services/);
  b.context.navigator.geolocation.getCurrentPosition = () => { throw new Error('blocked'); };
  b.run('requestCurrentLocation()');
  assert.equal(b.run('locationRequestPending'), false);
  assert.equal(b.elements.get('#gpsButton').disabled, false);
  assert.equal(b.timers.size, 0);
});
