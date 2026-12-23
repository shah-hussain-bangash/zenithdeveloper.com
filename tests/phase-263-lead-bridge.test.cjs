// Phase 263: offline-only regression checks for the committed Phase 244 bridge.
// Run: node --test tests/phase-263-lead-bridge.test.cjs
// A mocked MutationObserver and gtag are used; no requests, PII or GA4 events are sent.
const {test}=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const vm=require('node:vm');
const php=fs.readFileSync(path.join(__dirname,'../implementation/phase-244-custom-enquiry-success-ga4-event.php'),'utf8');
const source=php.match(/<script id="zenith-phase244-lead-success">([\s\S]*?)<\/script>/)[1];
const sending='Sending your enquiry…';
const success='Thank you. Your enquiry has been submitted. Our sales team will be in touch.';
const failed='We could not confirm delivery.';
function harness(tag=true){
  const calls=[];
  let callback, observers=0;
  function MutationObserver(cb){callback=cb;observers++;this.observe=()=>{};}
  const window={MutationObserver};
  if(tag)window.gtag=(...args)=>calls.push(JSON.parse(JSON.stringify(args)));
  const context=vm.createContext({window,MutationObserver,document:{body:{}}});
  vm.runInContext(source,context);
  function form(ready=true){
    const f={dataset:{directReady:String(ready)}};
    const s={nodeType:1,textContent:'',closest(selector){return selector==='.zenith-direct-form'?f:this;}};
    return s;
  }
  function status(s,text,n=1){
    s.textContent=text;
    callback(Array.from({length:n},()=>({target:s})));
  }
  return {calls,form,status,rerun:()=>vm.runInContext(source,context),observerCount:()=>observers};
}
const expected=['event','submit_lead_form',{form_type:'zenith_direct_enquiry'}];
test('confirmed success emits exactly one minimal event',()=>{const h=harness(),s=h.form();h.status(s,sending);h.status(s,success,3);assert.deepEqual(h.calls,[expected]);});
test('failure does not emit and clears pending state',()=>{const h=harness(),s=h.form();h.status(s,sending);h.status(s,failed);h.status(s,success);assert.deepEqual(h.calls,[]);});
test('retry after failure emits only if later confirmed',()=>{const h=harness(),s=h.form();h.status(s,sending);h.status(s,failed);h.status(s,sending);h.status(s,success);assert.deepEqual(h.calls,[expected]);});
test('success without observed sending is ignored',()=>{const h=harness(),s=h.form();h.status(s,success);assert.deepEqual(h.calls,[]);});
test('repeated success does not duplicate event',()=>{const h=harness(),s=h.form();h.status(s,sending);h.status(s,success);h.status(s,success);assert.deepEqual(h.calls,[expected]);});
test('uninitialized form cannot emit',()=>{const h=harness(),s=h.form(false);h.status(s,sending);h.status(s,success);assert.deepEqual(h.calls,[]);});
test('two forms have independent pending state',()=>{const h=harness(),a=h.form(),b=h.form();h.status(a,sending);h.status(b,success);h.status(a,success);h.status(b,sending);h.status(b,success);assert.deepEqual(h.calls,[expected,expected]);});
test('missing Google tag does not throw or fabricate delivery',()=>{const h=harness(false),s=h.form();h.status(s,sending);assert.doesNotThrow(()=>h.status(s,success));assert.deepEqual(h.calls,[]);});
test('duplicate script initializes one observer',()=>{const h=harness();h.rerun();assert.equal(h.observerCount(),1);});
