<form role="search" method="get" class="search-form flex" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;"><?php _e('Search for:', 'commercetickettingapis'); ?></label>
    <input type="search"
           class="flex-grow px-4 py-2.5 border border-gray-300 rounded-l-lg text-sm text-gray-900 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
           placeholder="<?php esc_attr_e('Search...', 'commercetickettingapis'); ?>"
           value="<?php echo get_search_query(); ?>"
           name="s" />
    <button type="submit" class="px-5 bg-primary text-white rounded-r-lg font-semibold hover:bg-primary-dark transition-colors text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <span class="hidden sm:inline ml-1.5"><?php _e('Search', 'commercetickettingapis'); ?></span>
    </button>
</form>
