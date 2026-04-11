<ul class="nav nav-tabs mb-4 topTap breadcrumb-nav" role="tablist">
    <button class="breadcrumb-nav-close"><i class="las la-times"></i></button>
    <li class="nav-item {{ menuActive(['admin.setting.notification.global.push','admin.setting.notification.global.push','admin.setting.notification.global.push']) }}" role="presentation">
        <a href="{{ route('admin.setting.notification.global.push') }}" class="nav-link text-dark" type="button">
            <i class="las la-globe"></i> @lang('Global Template')
        </a>
    </li>
    <li class="nav-item {{ menuActive('admin.setting.notification.push.settings') }}" role="presentation">
        <a href="{{ route('admin.setting.notification.push.settings') }}" class="nav-link text-dark" type="button">
            <i class="las la-bell"></i> @lang('Push Notification Setting')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.setting.notification.templates','admin.setting.notification.template.edit']) }}" role="presentation">
        <a href="{{ route('admin.setting.notification.templates') }}" class="nav-link text-dark" type="button">
            <i class="las la-list"></i> @lang('Notification Templates')
        </a>
    </li>
</ul>
