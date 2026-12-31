# Investment strategy guide: planner opt-in patch

Apply to existing active WPCode property and payment planner, not as standalone code. Preserve all other code.

## 1. Automatic trigger exclusion

Before:
```js
'/best-dubai-property-for-investors-uae'].includes
```

After:
```js
'/best-dubai-property-for-investors-uae','/dubai-property-investment-strategies'].includes
```

## 2. Insert in footerLink(), immediately before the existing footer enquiry lookup

```js
if(location.pathname.replace(/\/+$/,'')==='/dubai-property-investment-strategies'){
  const nav=document.querySelector('#zenith-strategy-quick-links');
  if(nav&&!nav.querySelector('#zm-strategy-open')){
    const link=document.createElement('a');
    link.id='zm-strategy-open';
    link.href='#zenith-budget';
    link.textContent='Find a home by budget';
    link.style.cssText='color:#d7b77a;text-decoration:underline;text-underline-offset:3px;font-size:15px;line-height:1.5';
    nav.append(link)
  }
}
```

Existing lookup:
```js
const a=document.querySelector('footer a.zf-enquire');
```

The delegated click handler already launches the planner for the unchanged hash. Rollback by reversing only these two replacements. No other exclusions, footer behavior or planner internals are modified. Full proprietary planner code and private data are excluded.
