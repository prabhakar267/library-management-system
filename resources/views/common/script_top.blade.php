<script type="text/javascript">
    var config = {};
    config.path = {};
    config.path.tpl = "{{ asset('static/custom/tpl') }}";
    config.path.ajax = "{{ url('/') }}";    
</script>

@yield('custom_top_script')