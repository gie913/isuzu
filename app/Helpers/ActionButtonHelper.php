<?php

namespace App\Helpers;

use Illuminate\Support\HtmlString;

class ActionButtonHelper
{
    /**
     * Render the Add / Create action button.
     *
     * @param string $url Target URL
     * @param string|null $label Button label (defaults to localized 'Add' / 'Tambah')
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function add(string $url, ?string $label = null, ?string $extraClass = null): HtmlString
    {
        $label = $label ?? __('form.add');
        $class = 'btn btn--primary' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeLabel = e($label);

        $html = <<<HTML
<a href="{$safeUrl}" class="{$class}" title="{$safeLabel}" aria-label="{$safeLabel}">
    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    {$safeLabel}
</a>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Save submit button.
     *
     * @param string|null $label Button label (defaults to localized 'Save' / 'Simpan')
     * @param string|null $formId Optional target form ID
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function save(?string $label = null, ?string $formId = null, ?string $extraClass = null): HtmlString
    {
        $label = $label ?? __('form.save');
        $class = 'btn btn--primary' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeLabel = e($label);
        $formAttr = $formId ? ' form="' . e($formId) . '"' : '';

        $html = <<<HTML
<button type="submit"{$formAttr} class="{$class}">{$safeLabel}</button>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Update submit button.
     *
     * @param string|null $label Button label (defaults to localized 'Update' / 'Simpan Perubahan')
     * @param string|null $formId Optional target form ID
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function update(?string $label = null, ?string $formId = null, ?string $extraClass = null): HtmlString
    {
        $label = $label ?? __('form.update');
        $class = 'btn btn--primary' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeLabel = e($label);
        $formAttr = $formId ? ' form="' . e($formId) . '"' : '';

        $html = <<<HTML
<button type="submit"{$formAttr} class="{$class}">{$safeLabel}</button>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Cancel / Back action button.
     *
     * @param string $url Target URL
     * @param string|null $label Button label (defaults to localized 'Cancel' / 'Batal')
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function cancel(string $url, ?string $label = null, ?string $extraClass = null): HtmlString
    {
        $label = $label ?? __('form.cancel');
        $class = 'btn btn--ghost' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeLabel = e($label);

        $html = <<<HTML
<a href="{$safeUrl}" class="{$class}" title="{$safeLabel}" aria-label="{$safeLabel}">{$safeLabel}</a>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Detail / View action button.
     *
     * @param string $url Target URL
     * @param string|null $title Tooltip and aria-label (defaults to localized 'Detail')
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function detail(string $url, ?string $title = null, ?string $extraClass = null): HtmlString
    {
        $title = $title ?? __('form.detail');
        $class = 'btn--icon' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeTitle = e($title);

        $html = <<<HTML
<a href="{$safeUrl}" class="{$class}" title="{$safeTitle}" aria-label="{$safeTitle}">
    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
</a>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Edit action button.
     *
     * @param string $url Target URL
     * @param string|null $title Tooltip and aria-label (defaults to localized 'Edit')
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function edit(string $url, ?string $title = null, ?string $extraClass = null): HtmlString
    {
        $title = $title ?? __('form.edit');
        $class = 'btn--icon' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeTitle = e($title);

        $html = <<<HTML
<a href="{$safeUrl}" class="{$class}" title="{$safeTitle}" aria-label="{$safeTitle}">
    <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
</a>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render the Delete action button with its form and SweetAlert confirmation.
     *
     * @param string $url Target form action URL
     * @param string|null $confirmMessage Optional custom confirmation message
     * @param string|null $title Tooltip and aria-label (defaults to localized 'Delete' / 'Hapus')
     * @param string|null $extraClass Additional CSS classes
     * @param string|null $recordName Name or title of the record to display in delete confirmation
     * @return HtmlString
     */
    public static function delete(
        string $url,
        ?string $confirmMessage = null,
        ?string $title = null,
        ?string $extraClass = null,
        ?string $recordName = null
    ): HtmlString {
        $title = $title ?? __('form.delete');
        $class = 'btn--icon' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeTitle = e($title);
        $csrfToken = csrf_token();

        $defaultConfirm = $recordName
            ? "Are you sure you want to delete {$recordName}?"
            : ($confirmMessage ?? 'Are you sure you want to delete this record?');
        $escapedConfirm = addslashes(htmlspecialchars($defaultConfirm, ENT_QUOTES, 'UTF-8'));

        $safeRecordName = $recordName !== null ? e($recordName) : '';
        $dataRecordAttr = $recordName !== null ? ' data-record-name="' . $safeRecordName . '"' : '';
        $dataMsgAttr = $confirmMessage !== null ? ' data-swal-message="' . e($confirmMessage) . '"' : '';

        $html = <<<HTML
<form action="{$safeUrl}" method="POST" class="form-delete-swal" style="display:inline;"{$dataRecordAttr}{$dataMsgAttr}>
    <input type="hidden" name="_token" value="{$csrfToken}">
    <input type="hidden" name="_method" value="DELETE">
    <button type="submit" class="{$class}" title="{$safeTitle}" aria-label="{$safeTitle}" style="color:var(--danger, #ef4444);">
        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
    </button>
</form>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render a text-labeled Delete action button (for detail/form action bars) with SweetAlert confirmation.
     *
     * @param string $url Target form action URL
     * @param string|null $label Button label (defaults to localized 'Delete' / 'Hapus')
     * @param string|null $recordName Name or title of the record to display in delete confirmation
     * @param string|null $confirmMessage Optional custom confirmation message
     * @param string|null $extraClass Additional CSS classes
     * @return HtmlString
     */
    public static function deleteButton(
        string $url,
        ?string $label = null,
        ?string $recordName = null,
        ?string $confirmMessage = null,
        ?string $extraClass = null
    ): HtmlString {
        $label = $label ?? __('form.delete');
        $class = 'btn btn--ghost' . ($extraClass ? ' ' . e($extraClass) : '');
        $safeUrl = e($url);
        $safeLabel = e($label);
        $csrfToken = csrf_token();

        $dataRecordAttr = $recordName !== null ? ' data-record-name="' . e($recordName) . '"' : '';
        $dataMsgAttr = $confirmMessage !== null ? ' data-swal-message="' . e($confirmMessage) . '"' : '';

        $html = <<<HTML
<form action="{$safeUrl}" method="POST" class="form-delete-swal" style="display:inline;"{$dataRecordAttr}{$dataMsgAttr}>
    <input type="hidden" name="_token" value="{$csrfToken}">
    <input type="hidden" name="_method" value="DELETE">
    <button type="submit" class="{$class}" style="color:var(--danger, #ef4444); border-color: rgba(239, 68, 68, 0.2);">{$safeLabel}</button>
</form>
HTML;

        return new HtmlString($html);
    }

    /**
     * Render a combined action group containing view/detail, edit, and/or delete.
     *
     * @param string|null $editUrl
     * @param string|null $deleteUrl
     * @param string|null $detailUrl
     * @param array $options
     * @return HtmlString
     */
    public static function actions(?string $editUrl = null, ?string $deleteUrl = null, ?string $detailUrl = null, array $options = []): HtmlString
    {
        $buttons = [];

        if ($detailUrl) {
            $buttons[] = self::detail($detailUrl, $options['detail_title'] ?? null);
        }

        if ($editUrl) {
            $buttons[] = self::edit($editUrl, $options['edit_title'] ?? null);
        }

        if ($deleteUrl) {
            $buttons[] = self::delete(
                $deleteUrl,
                $options['confirm_delete'] ?? null,
                $options['delete_title'] ?? null,
                $options['extra_class'] ?? null,
                $options['record_name'] ?? null
            );
        }

        $html = '<div class="data-cell-actions" style="justify-content: flex-end;">' . implode(' ', $buttons) . '</div>';

        return new HtmlString($html);
    }
}
