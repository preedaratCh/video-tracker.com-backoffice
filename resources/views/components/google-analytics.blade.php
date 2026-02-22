@if(config('app.google_analytics_id') && config('app.env') === 'production')
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ config('app.google_analytics_id') }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '{{ config('app.google_analytics_id') }}', {
    page_title: document.title,
    page_location: window.location.href
  });
</script>
@endif
