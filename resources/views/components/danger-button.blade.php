<button {{ $attributes->merge(['type' => 'submit', 'class' => 'wh-btn-danger']) }}>
    {{ $slot }}
</button>
