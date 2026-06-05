
AOS.init({
    offset: 120,
    duration: 800,
    once: true
});
AOS.init({
    // 10% logic: 120px offset ka matlab hai jab element screen ke bottom 
    // se 120px upar aayega tabhi animation start hogi.
    offset: 120,

    // Animation ki speed (jitna zyada, utna smooth slow motion)
    duration: 1000,

    // Animation ka style (start aur end mein smooth brake lagna)
    easing: 'ease-in-out',

    // Animation sirf ek baar chalegi (baar baar scroll pe nahi)
    once: true,

    // Mobile pe animation delay hatane ke liye
    disable: 'mobile'
});