<!-- Loading GIF -->
<div id="loading" style="display: none;">
    <img src="/path/to/loading.gif" alt="Loading..." />
</div>

<!-- Your content -->
<div id="content">
    @yield('content')
</div>

<!-- Script to toggle the loading GIF -->
<script>
    function showLoading() {
        document.getElementById('loading').style.display = 'block';
        document.getElementById('content').style.display = 'none';
    }

    function hideLoading() {
        document.getElementById('loading').style.display = 'none';
        document.getElementById('content').style.display = 'block';
    }
</script>
