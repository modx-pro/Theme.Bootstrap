<li class="nav-item dropdown [[+classnames]]">
    <a class="nav-link" href="[[+link]]" [[+attributes]] [[+isHere:is=`1`:then=`aria-current="page"`]]>[[+menutitle]]</a>
    <button type="button" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="[[%themebootstrap_toggle_dropdown? &namespace=`themebootstrap`]]">
        <span class="visually-hidden">[[%themebootstrap_toggle_dropdown? &namespace=`themebootstrap`]]</span>
    </button>
    <ul class="dropdown-menu">[[+wrapper]]</ul>
</li>