<?php

use App\Helpers\ActionButtonHelper;
use Illuminate\Support\HtmlString;

if (!function_exists('btn_add')) {
    /**
     * Render theme add/create button.
     *
     * @param string $url
     * @param string|null $label
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_add(string $url, ?string $label = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::add($url, $label, $extraClass);
    }
}

if (!function_exists('btn_save')) {
    /**
     * Render theme save submit button.
     *
     * @param string|null $label
     * @param string|null $formId
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_save(?string $label = null, ?string $formId = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::save($label, $formId, $extraClass);
    }
}

if (!function_exists('btn_update')) {
    /**
     * Render theme update submit button.
     *
     * @param string|null $label
     * @param string|null $formId
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_update(?string $label = null, ?string $formId = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::update($label, $formId, $extraClass);
    }
}

if (!function_exists('btn_cancel')) {
    /**
     * Render theme cancel/back button.
     *
     * @param string $url
     * @param string|null $label
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_cancel(string $url, ?string $label = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::cancel($url, $label, $extraClass);
    }
}

if (!function_exists('btn_edit')) {
    /**
     * Render theme edit button.
     *
     * @param string $url
     * @param string|null $title
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_edit(string $url, ?string $title = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::edit($url, $title, $extraClass);
    }
}

if (!function_exists('btn_delete')) {
    /**
     * Render theme delete button.
     *
     * @param string $url
     * @param string|null $confirmMessage
     * @param string|null $title
     * @param string|null $extraClass
     * @param string|null $recordName
     * @return HtmlString
     */
    function btn_delete(string $url, ?string $confirmMessage = null, ?string $title = null, ?string $extraClass = null, ?string $recordName = null): HtmlString
    {
        return ActionButtonHelper::delete($url, $confirmMessage, $title, $extraClass, $recordName);
    }
}

if (!function_exists('btn_delete_action')) {
    /**
     * Render theme text-labeled delete button for detail/form action bars.
     *
     * @param string $url
     * @param string|null $label
     * @param string|null $recordName
     * @param string|null $confirmMessage
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_delete_action(string $url, ?string $label = null, ?string $recordName = null, ?string $confirmMessage = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::deleteButton($url, $label, $recordName, $confirmMessage, $extraClass);
    }
}

if (!function_exists('btn_detail')) {
    /**
     * Render theme detail/view button.
     *
     * @param string $url
     * @param string|null $title
     * @param string|null $extraClass
     * @return HtmlString
     */
    function btn_detail(string $url, ?string $title = null, ?string $extraClass = null): HtmlString
    {
        return ActionButtonHelper::detail($url, $title, $extraClass);
    }
}

if (!function_exists('upload_setup_attrs')) {
    /**
     * Render data-attributes string for an upload input based on MUploadSetup.
     *
     * @param string|null $moduleId
     * @param string $name
     * @param array $extra
     * @return HtmlString
     */
    function upload_setup_attrs(?string $moduleId, string $name, array $extra = []): HtmlString
    {
        return new HtmlString(\App\Helpers\UploadSetupHelper::getAttributes($moduleId, $name, $extra));
    }
}

if (!function_exists('btn_actions')) {
    /**
     * Render action buttons group.
     *
     * @param string|null $editUrl
     * @param string|null $deleteUrl
     * @param string|null $detailUrl
     * @param array $options
     * @return HtmlString
     */
    function btn_actions(?string $editUrl = null, ?string $deleteUrl = null, ?string $detailUrl = null, array $options = []): HtmlString
    {
        return ActionButtonHelper::actions($editUrl, $deleteUrl, $detailUrl, $options);
    }
}

if (!function_exists('show_image')) {
    /**
     * Render an image wrapped in a GLightbox preview.
     *
     * @param string|null $url Image source URL or path
     * @param int|string|null $width Image display width (number in px or CSS dimension string)
     * @param int|string|null $height Image display height (number in px or CSS dimension string)
     * @param array $options Additional options (alt, gallery, title, description, class, wrapper_class, fit, radius, border)
     * @return HtmlString
     */
    function show_image(?string $url, int|string|null $width = 80, int|string|null $height = 80, array $options = []): HtmlString
    {
        return \App\Helpers\ImageHelper::show($url, $width, $height, $options);
    }
}

