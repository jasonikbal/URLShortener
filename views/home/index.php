<?php require_once '../views/layouts/header.php'; ?>

<div class="card">
    <h1>Shorten Your Link</h1>
    <p>Paste your long URL here and get a short one instantly.</p>

    <form action="<?php echo BASE_URL; ?>/shorten" method="POST" class="shorten-form">
        <input type="text" name="long_url" placeholder="Paste URL here..." required>
        <button type="submit">Shorten</button>
    </form>

    <?php if (isset($data['error'])): ?>
        <div class="alert error">
            <?php echo $data['error']; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($data['short_url'])): ?>
        <div class="result">
            <p>Your short link:</p>
            <div class="link-box">
                <input type="text" value="<?php echo $data['short_url']; ?>" id="shortUrl" readonly>
                <button onclick="copyLink()">Copy</button>
            </div>
            <p style="margin-top: 10px; font-size: 0.9em;">
                <a href="<?php echo BASE_URL; ?>/stats/<?php echo basename($data['short_url']); ?>">View Stats</a>
            </p>
        </div>
    <?php endif; ?>
</div>

<script>
function copyLink() {
    var copyText = document.getElementById("shortUrl");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("Copied the link: " + copyText.value);
}
</script>

<?php require_once '../views/layouts/footer.php'; ?>