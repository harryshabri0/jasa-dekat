@php($measurementId = config('analytics.google.measurement_id'))

@if(config('analytics.google.enabled') && filled($measurementId))
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ $measurementId }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ $measurementId }}', {
      anonymize_ip: true
    });
  </script>
@endif
