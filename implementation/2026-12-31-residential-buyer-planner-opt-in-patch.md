# Residential buyer guide: property planner opt-in patch

Apply to the existing active WPCode property and payment planner, not as a standalone snippet. Only the following unique fragments were replaced; preserve all unrelated code.

## 1. Automatic trigger exclusion

Before:
```js
'/dubai-real-estate-investment-opportunities'].includes
```

After:
```js
'/dubai-real-estate-investment-opportunities','/best-dubai-property-for-investors-uae'].includes
```

## 2. Insert before the existing footer enquiry link lookup inside footerLink()

```js
if(location.pathname.replace(/\/+$/,'')==='/best-dubai-property-for-investors-uae'){
  const nav=document.querySelector('#zenith-phase329-buyer-nav');
  if(nav&&!nav.querySelector('#zm-buyer-open')){
    const link=document.createElement('a');
    link.id='zm-buyer-open';
    link.href='#zenith-budget';
    link.textContent='Find a home by budget';
    link.style.cssText='color:#d7b77a;text-decoration:underline;text-underline-offset:3px;font-size:15px;line-height:1.5';
    nav.append(link)
  }
}
```

Insert immediately before:
```js
const a=document.querySelector('footer a.zf-enquire');
```

The existing delegated click handler launches the planner for the unchanged `#zenith-budget` target. The same exact path guard and unique link ID prevent unrelated route changes and duplicate links.

Rollback: reverse the two fragments only; retain prior route exclusions and existing footer logic. Production was verified on a 390 px emulated viewport and in a fresh Google live test. Full proprietary planner code and confidential data are excluded.
