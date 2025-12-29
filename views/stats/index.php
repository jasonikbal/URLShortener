<?php require_once '../views/layouts/header.php'; ?>

<div class="card">
    <h1>Link Statistics</h1>
    <p>See how your link is performing.</p>

    <div class="stats-container">
        <div class="stat-item">
            <h3>Total Clicks</h3>
            <div class="stat-number"><?php echo $data['url_data']->clicks; ?></div>
        </div>

        <div class="url-details">
            <p><strong>Original URL:</strong> <a href="<?php echo $data['url_data']->long_url; ?>" target="_blank"
                    class="truncate"><?php echo $data['url_data']->long_url; ?></a></p>
            <p><strong>Short URL:</strong> <a href="<?php echo $data['short_url']; ?>"
                    target="_blank"><?php echo $data['short_url']; ?></a></p>
            <p><strong>Created At:</strong>
                <?php echo date('F j, Y, g:i a', strtotime($data['url_data']->created_at)); ?></p>
        </div>
    </div>

    <a href="<?php echo BASE_URL; ?>" class="btn-back">Create Another Link</a>
</div>

<?php require_once '../views/layouts/footer.php'; ?>