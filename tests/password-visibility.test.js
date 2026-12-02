import test from 'node:test';
import assert from 'node:assert/strict';
import {enhancePassword} from '../public/js/password-visibility.mjs';

function field(id = 'password') {
    const nodes = new Map();
    const doc = {getElementById: key => nodes.get(key), createElement: () => ({
        attrs: {}, handlers: {}, children: [],
        classList: {toggle(name, value) {this[name] = value;}},
        setAttribute(name, value) {this.attrs[name] = value;},
        addEventListener(name, fn) {this.handlers[name] = fn;},
        append(...children) {this.children.push(...children);},
    })};
    const input = {id, type: 'password', value: 'sample-secret', name: 'password', required: true,
        autocomplete: 'current-password', dataset: {}, ownerDocument: doc, before(wrapper) {this.wrapper = wrapper;}};
    if (id) nodes.set(id, input);
    return input;
}
test('eye reveals and masks the password without submitting or changing field data', () => {
    const input = field();
    const {button} = enhancePassword(input);
    assert.equal(button.type, 'button');
    assert.equal(button.attrs['aria-controls'], 'password');
    assert.equal(button.attrs['aria-label'], 'Show password');
    assert.equal(button.attrs['aria-pressed'], 'false');
    button.handlers.click();
    assert.equal(input.type, 'text');
    assert.equal(button.attrs['aria-label'], 'Hide password');
    assert.equal(button.attrs['aria-pressed'], 'true');
    button.handlers.click();
    assert.equal(input.type, 'password');
    assert.equal(input.value, 'sample-secret');
    assert.equal(input.name, 'password');
    assert.equal(input.required, true);
    assert.equal(input.autocomplete, 'current-password');
    assert.equal(enhancePassword(input), null);
});
test('confirmation field has an independent toggle and a generated accessible target', () => {
    const password = field();
    const confirmation = field('');
    const a = enhancePassword(password);
    const b = enhancePassword(confirmation, 1);
    assert.equal(b.button.attrs['aria-controls'], confirmation.id);
    assert.ok(confirmation.id);
    b.button.handlers.click();
    assert.equal(confirmation.type, 'text');
    assert.equal(password.type, 'password');
    assert.equal(a.button.attrs['aria-pressed'], 'false');
});
