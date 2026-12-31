# Scoped planner opt-in patch

Existing WPCode property and payment planner snippet; modify only the following two precise source fragments. No complete planner code or business data is included. The existing implementation already exposes the voluntary planner through an anchor with href="#zenith-budget".

## Change 1: exact page exclusion

Immediately before the existing exclusion array's closing bracket, extend the existing last entry:

Before:
```javascript
'/joint-venture-partnership-in-dubai'].includes(location.pathname.replace
```

After:
```javascript
'/joint-venture-partnership-in-dubai','/dubai-real-estate-investment-opportunities'].includes(location.pathname.replace
```

The existing 30% scroll condition remains unchanged for nonexcluded routes.

## Change 2: contextual voluntary entry point

Insert the following scoped block immediately after `mount();` inside the existing `footerLink()` function, before existing footer logic:

```javascript
if(location.pathname.replace(/\/+$/,'')==='/dubai-real-estate-investment-opportunities'){
    const nav=document.querySelector('.zenith-phase129-investment-jump');
    if(nav&&!nav.querySelector('#zm-guide-open')){
        const link=document.createElement('a');
        link.id='zm-guide-open';
        link.href='#zenith-budget';
        link.textContent='Find a home by budget';
        link.style.cssText='color:#d7b77a;text-decoration:underline;font-size:15px;line-height:1.5';
        nav.append(link);
    }
}
```

The existing planner click listener handles the new link. Keep its existing logic, all existing exclusions, footer initialization, property data, consent wording, form delivery and close behavior unchanged. Restore the prior WPCode revision to roll back. Apply only once; do not create a duplicate planner snippet.
