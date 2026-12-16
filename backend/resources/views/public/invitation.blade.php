@php
    $templateView = $invitation->template->view_path ?? null;
    if (!$templateView || !view()->exists($templateView)) {
        $templateView = 'templates.default';
    }
@endphp

@include($templateView, [
    'invitation' => $invitation,
    'guest' => $guest ?? null,
    'guestName' => $guestName ?? null,
    'isPreview' => $isPreview ?? false,
])