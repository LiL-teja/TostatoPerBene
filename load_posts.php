<?php
include('db_config.php');

$offset = isset($_POST['offset']) ? (int)$_POST['offset'] : 0;
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 12;

$sql = "SELECT * FROM post ORDER BY dataPubb DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

if ($result->num_rows > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        ?>
        <article class="post-card">
            <div class="post-img">
                <img src="img/upload/post/<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['titolo']); ?>">
            </div>
            <div class="post-content">
                <span class="post-tag"><?php echo htmlspecialchars($row['tag']); ?></span>
                
                <h2 class="post-title">
                    <a href="post.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:inherit;">
                        <?php echo htmlspecialchars($row['titolo']); ?>
                    </a>
                </h2>
                
                <div class="post-footer">
                    <a href="post.php?id=<?php echo $row['id']; ?>#commenta" class="footer-action" style="text-decoration:none; color:inherit;">Commenta</a>
                </div>
            </div>
        </article>
        <?php
    }
}
?>