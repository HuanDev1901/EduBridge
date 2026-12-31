<main class="container py-5">
    <?php
    foreach ($calculateMovieRevenue as $row) {
        echo "<p>Role: " . $row['name'] . "</p>";

        echo "<hr>";
    }

    ?>
    <button type="button" class="btn btn-primary">Primary</button>
</main>