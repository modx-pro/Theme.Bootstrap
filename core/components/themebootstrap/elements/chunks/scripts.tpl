[[++themebootstrap_jquery:is=`3.7.1`:then=`<script src="[[++assets_url]]components/themebootstrap/js/jquery-3.7.1.min.js"></script>`]]
[[++themebootstrap_jquery:is=`4.0.0`:then=`<script src="[[++assets_url]]components/themebootstrap/js/jquery-4.0.0.min.js"></script>`]]
[[++themebootstrap_jquery:is=`4.0.0+migrate`:then=`<script src="[[++assets_url]]components/themebootstrap/js/jquery-4.0.0.min.js"></script><script src="[[++assets_url]]components/themebootstrap/js/jquery-migrate-3.5.2.min.js"></script>`]]
[[++themebootstrap_jquery:is=`none`:then=`[[++themebootstrap_use_jquery:is=`1`:then=`<script src="[[++assets_url]]components/themebootstrap/js/jquery-3.7.1.min.js"></script>`]]`]]
[[++themebootstrap_color_mode:is=`auto`:then=`<script>
(function () {
    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var apply = function () { document.documentElement.setAttribute('data-bs-theme', media.matches ? 'dark' : 'light'); };
    apply();
    media.addEventListener('change', apply);
    try {
        var stored = localStorage.getItem('themebootstrap_color_mode');
        if (stored) document.documentElement.setAttribute('data-bs-theme', stored);
    } catch (e) {}
})();
</script>`]]
<script src="[[++assets_url]]components/themebootstrap/js/bootstrap.bundle.min.js"></script>