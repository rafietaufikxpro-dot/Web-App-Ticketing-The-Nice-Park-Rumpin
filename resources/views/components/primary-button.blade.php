<button {{ $attributes->merge(['type' => 'submit', 'class' => 'park-btn-primary']) }}>
    {{ $slot }}
</button>
