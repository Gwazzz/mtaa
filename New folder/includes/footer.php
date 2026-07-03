<footer>
    <p>&copy;
    <?php
    $startYear = 2026;
    $thisYear = date('Y');
    if ($startYear == $thisYear) {
        echo $startYear;
    } else {
        echo "{$startYear}&ndash;{$thisYear}";
    }
    ?>
    mtaa</p>
</footer>
 