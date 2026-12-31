<figure class="message-photo-wrap">
    <img
        src="{{ $photo['src'] }}"
        alt="{{ $photo['title'] }}"
        class="message-photo"
        loading="lazy"
    >
    <figcaption class="text-xs" style="margin-top: 12px;">
        <strong>{{ $photo['title'] }}</strong>
    </figcaption>
</figure>
