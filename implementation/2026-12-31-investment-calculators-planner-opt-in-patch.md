# Calculator-specific opt-in patch

Apply to existing active WPCode property and payment planner. Do not install independently.

## 1. Add exact paths to automatic trigger exception list

Before:
```js
'/dubai-property-investment-strategies'].includes
```

After:
```js
'/dubai-property-investment-strategies','/dubai-property-purchase-cost-calculator','/dubai-property-rental-yield-calculator'].includes
```

## 2. Insert inside footerLink() before existing footer enquiry lookup

```js
const toolPath=location.pathname.replace(/\/+$/,'');
const toolSelector=toolPath==='/dubai-property-purchase-cost-calculator'?'#zenith-cost-tool a[href="/dubai-property-rental-yield-calculator/"]':toolPath==='/dubai-property-rental-yield-calculator'?'#zenith-yield-tool a[href="/dubai-property-purchase-cost-calculator/"]':'';
if(toolSelector){
  const related=document.querySelector(toolSelector);
  if(related&&!document.querySelector('#zm-calculator-open')){
    const link=document.createElement('a');
    link.id='zm-calculator-open';
    link.href='#zenith-budget';
    link.textContent='Find a home by budget';
    link.style.cssText='color:#604b25;text-decoration:underline;text-underline-offset:3px';
    const p=document.createElement('p');
    p.append(link);
    related.parentElement.after(p)
  }
}
```

Existing lookup:
```js
const a=document.querySelector('footer a.zf-enquire');
```

The existing delegated planner handler launches for the unchanged hash. Roll back only these two additions if needed. Calculation code is untouched. Full proprietary code and private data excluded.
