const assert=require('node:assert/strict');
const {analyze}=require('../assets/electricity.js');
const rows=[{start:'2026-10-25T00:00:00Z',end:'2026-10-25T00:15:00Z',price:-20},{start:'2026-10-25T00:15:00Z',end:'2026-10-25T01:15:00Z',price:80}];
const a=analyze(rows,Date.parse('2026-10-25T00:30:00Z'));
assert.equal(a.average,60);assert.equal(a.min.price,-20);assert.equal(a.max.price,80);assert.equal(a.current,rows[1]);assert.equal(analyze([],Date.now()),null);assert.equal(analyze(rows,Date.parse(rows[1].end)).current,undefined);
console.log('PASS: duration-weighted average, negative prices, UTC intervals and exclusive end boundary');
