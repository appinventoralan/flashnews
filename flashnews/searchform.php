<form role="search" method="get" class="header-search" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="search" name="s" placeholder="Search FlashNews" value="<?php echo get_search_query(); ?>" required>
    <button type="submit" aria-label="Search">&#128269;</button>
</form>
