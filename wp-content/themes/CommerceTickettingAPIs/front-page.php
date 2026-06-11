<?php get_header();

$stats = commerce_get_ticket_stats();
$endpoints = commerce_get_api_endpoints();
$features = commerce_get_features();
$plugin_active = commerce_is_tm_active();
?>

<main id="primary" class="site-main">

    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-pattern"></div>
        <div class="hero-glow hero-glow-1"></div>
        <div class="hero-glow hero-glow-2"></div>
        <div class="hero-ring hero-ring-1"></div>
        <div class="hero-ring hero-ring-2"></div>
        <div class="hero-ring hero-ring-3"></div>
        <div class="container mx-auto relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="hero-tag mb-6 reveal">
                    <span class="w-2 h-2 rounded-full" style="background:#818cf8"></span>
                    <?php echo commerce_get_tagline(); ?>
                </div>

                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight leading-tight mb-6 reveal" style="transition-delay:0.1s">
                    <span class="text-indigo"><?php _e('Welcome to', 'commercetickettingapis'); ?></span><br>
                    <?php bloginfo('name'); ?>
                </h1>

                <p class="text-lg sm:text-xl max-w-3xl mx-auto mb-10 reveal leading-relaxed" style="transition-delay:0.2s;color:rgba(255,255,255,0.7)">
                    <?php echo commerce_get_purpose(); ?>
                </p>

                <div class="flex flex-row sm:flex-row justify-center gap-4 reveal" style="transition-delay:0.3s">
                    <a href="#services" class="btn btn-white btn-lg shadow-lg">
                        <?php _e('Our Services', 'commercetickettingapis'); ?>
                        <!-- <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg> -->
                    </a>
                    <a href="<?php echo $plugin_active ? '#submit-ticket' : esc_url(home_url('/contact')); ?>" class="btn btn-white-outline btn-lg">
                        <?php $plugin_active ? _e('Submit a Ticket', 'commercetickettingapis') : _e('Get in Touch', 'commercetickettingapis'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section-light py-20 md:py-28">
        <div class="section-grid"></div>
        <div class="container mx-auto relative z-10">
            <div class="text-center mb-16 reveal">
                <span class="section-label"><?php echo $plugin_active ? __('API Categories & Departments', 'commercetickettingapis') : __('What We Offer', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mt-3 tracking-tight">
                    <?php echo $plugin_active ? __('Available Services', 'commercetickettingapis') : __('Core Services', 'commercetickettingapis'); ?>
                </h2>
                <div class="divider-line"></div>
                <p class="text-gray-500 mt-6 max-w-xl mx-auto">
                    <?php echo $plugin_active
                        ? __('Browse our ticket categories and departments. Each linked to the tm/v1 REST API.', 'commercetickettingapis')
                        : __('Enterprise-grade API infrastructure built for modern business operations.', 'commercetickettingapis'); ?>
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <?php foreach ($endpoints as $endpoint) : ?>
                    <div class="service-card card-accent reveal">
                        <div class="service-icon">
                            <?php echo commerce_icon($endpoint['icon'], 'w-5 h-5'); ?>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2"><?php echo esc_html($endpoint['label']); ?></h3>
                        <p class="text-sm text-gray-500 leading-relaxed"><?php echo esc_html($endpoint['description']); ?></p>
                        <div class="mt-4 text-xs text-gray-400 font-medium">
                            <?php echo sprintf(__('%d associated items', 'commercetickettingapis'), $endpoint['routes']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-mid py-20 md:py-28">
        <div class="container mx-auto relative z-10">
            <div class="text-center mb-16 reveal">
                <span class="section-label"><?php _e('Platform Features', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mt-3 tracking-tight">
                    <?php echo $plugin_active ? __('Ticket Management Capabilities', 'commercetickettingapis') : __('Built for Enterprise', 'commercetickettingapis'); ?>
                </h2>
                <div class="divider-line"></div>
                <p class="text-gray-500 mt-6 max-w-2xl mx-auto"><?php echo commerce_get_purpose(); ?></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8">
                <?php foreach ($features as $feature) : ?>
                    <div class="card card-accent reveal">
                        <div class="card-body flex items-start gap-4">
                            <div class="w-12 h-12 rounded-lg bg-primary-subtle flex items-center justify-center flex-shrink-0">
                                <?php echo commerce_icon($feature['icon'], 'w-5 h-5 text-primary'); ?>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-1"><?php echo esc_html($feature['title']); ?></h3>
                                <p class="text-sm text-gray-500 leading-relaxed"><?php echo esc_html($feature['description']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-light py-20 md:py-28">
        <div class="section-grid"></div>
        <div class="container mx-auto relative z-10">
            <div class="text-center mb-16 reveal">
                <span class="section-label"><?php _e('REST API', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mt-3 tracking-tight"><?php _e('API Endpoints', 'commercetickettingapis'); ?></h2>
                <div class="divider-line"></div>
                <p class="text-gray-500 mt-6 max-w-xl mx-auto"><?php _e('All endpoints are available under the', 'commercetickettingapis'); ?> <code class="text-sm bg-gray-100 px-2 py-0.5 rounded font-mono">commerce-ticketing/v1</code> <?php _e('namespace.', 'commercetickettingapis'); ?></p>
            </div>

            <div class="max-w-3xl mx-auto space-y-3 reveal">
                <?php
                $api_endpoints_list = array(
                    array('method' => 'GET',    'route' => '/status',          'desc' => __('System status & workflow config', 'commercetickettingapis')),
                    array('method' => 'GET',    'route' => '/tickets/stats',   'desc' => __('Ticket counts by status & priority', 'commercetickettingapis')),
                    array('method' => 'GET',    'route' => '/categories',      'desc' => __('All ticket categories', 'commercetickettingapis')),
                    array('method' => 'GET',    'route' => '/departments',     'desc' => __('All support departments', 'commercetickettingapis')),
                    array('method' => 'GET',    'route' => '/knowledgebase',   'desc' => __('Knowledgebase articles', 'commercetickettingapis')),
                    array('method' => 'POST',   'route' => '/tickets',         'desc' => __('Create a new ticket', 'commercetickettingapis')),
                    array('method' => 'GET',    'route' => '/system/health',   'desc' => __('Server & environment health', 'commercetickettingapis')),
                );
                ?>
                <?php foreach ($api_endpoints_list as $ep) : ?>
                    <div class="ep-row">
                        <span class="shrink-0 inline-flex items-center justify-center w-16 text-xs font-bold px-2 py-1 rounded <?php echo $ep['method'] === 'GET' ? 'badge-get' : 'badge-post'; ?> uppercase tracking-wider"><?php echo $ep['method']; ?></span>
                        <code class="text-sm font-mono text-gray-800 shrink-0">/<?php echo $ep['route']; ?></code>
                        <span class="text-sm text-gray-500"><?php echo $ep['desc']; ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="text-center pt-6">
                    <a href="<?php echo esc_url(rest_url('commerce-ticketing/v1/status')); ?>" target="_blank" class="btn btn-outline btn-sm">
                        <?php _e('Try the Status Endpoint', 'commercetickettingapis'); ?> &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-dark py-20 md:py-28">
        <div class="section-grid section-grid-dark"></div>
        <div class="container mx-auto relative z-10">
            <div class="text-center mb-12 reveal">
                <span class="section-label" style="color:#818cf8"><?php _e('Metrics', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-3 tracking-tight"><?php _e('Platform Overview', 'commercetickettingapis'); ?></h2>
                <div class="divider-line"></div>
            </div>
            <div class="flex flex-row flex-wrap gap-4 justify-center reveal">
                <div class="stat-card" style="min-width:180px;flex:1">
                    <div class="stat-value"><?php echo number_format($stats['total']); ?></div>
                    <div class="stat-label"><?php _e('Total Tickets', 'commercetickettingapis'); ?></div>
                </div>
                <div class="stat-card" style="min-width:180px;flex:1">
                    <div class="stat-value"><?php echo number_format($stats['categories']); ?></div>
                    <div class="stat-label"><?php _e('Categories', 'commercetickettingapis'); ?></div>
                </div>
                <div class="stat-card" style="min-width:180px;flex:1">
                    <div class="stat-value"><?php echo number_format($stats['departments']); ?></div>
                    <div class="stat-label"><?php _e('Departments', 'commercetickettingapis'); ?></div>
                </div>
                <div class="stat-card" style="min-width:180px;flex:1">
                    <div class="stat-value"><?php echo number_format($stats['agents']); ?></div>
                    <div class="stat-label"><?php _e('Support Agents', 'commercetickettingapis'); ?></div>
                </div>
            </div>
            <?php if (!empty($stats['by_status'])) : ?>
                <div class="mt-8 max-w-lg mx-auto reveal">
                    <div class="status-card">
                        <h4 class="text-white text-sm font-semibold mb-3"><?php _e('Tickets by Status', 'commercetickettingapis'); ?></h4>
                        <div class="space-y-2">
                            <?php foreach ($stats['by_status'] as $item) : ?>
                                <?php if ((int) $item->count === 0) continue; ?>
                                <div class="flex items-center justify-between">
                                    <span class="status-label capitalize"><?php echo esc_html(str_replace('_', ' ', $item->status)); ?></span>
                                    <span class="status-value"><?php echo number_format((int) $item->count); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section-light py-20 md:py-24">
        <div class="container mx-auto relative z-10">
            <div class="max-w-2xl mx-auto text-center reveal">
                <span class="section-label"><?php _e('About', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-3 tracking-tight"><?php _e('Built by Gideon', 'commercetickettingapis'); ?></h2>
                <div class="divider-line"></div>
                <p class="text-gray-500 mt-6 leading-relaxed">
                    <?php _e('This platform was architected to bridge the gap between WordPress and modern API-driven business ecosystems. Every component is designed for reliability, security, and seamless integration with enterprise tools.', 'commercetickettingapis'); ?>
                </p>
                <div class="about-card mt-8 mx-auto " style="width:fit-content">
                    <div class="about-avatar">G</div>
                    <div>
                        <p class="font-semibold text-gray-900"><?php echo commerce_get_creator(); ?></p>
                        <p class="text-sm text-gray-500"><?php echo commerce_get_creator_role(); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if ($plugin_active) : ?>
    <section id="submit-ticket" class="section-mid py-20 md:py-24">
        <div class="container mx-auto max-w-2xl relative z-10">
            <div class="text-center mb-12 reveal">
                <span class="section-label"><?php _e('Get Support', 'commercetickettingapis'); ?></span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-3 tracking-tight"><?php _e('Submit a Ticket', 'commercetickettingapis'); ?></h2>
                <div class="divider-line"></div>
                <p class="text-gray-500 mt-6"><?php _e('Fill out the form below and our team will get back to you.', 'commercetickettingapis'); ?></p>
            </div>

            <?php if (!is_user_logged_in()) : ?>
                <div class="form-card text-center reveal">
                    <p class="text-gray-600 mb-4"><?php _e('You need to log in to submit a ticket.', 'commercetickettingapis'); ?></p>
                    <a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>" class="btn btn-primary"><?php _e('Log In', 'commercetickettingapis'); ?></a>
                </div>
            <?php else : ?>
                <form id="tm-submit-ticket-form" class="form-card space-y-6 reveal">
                    <div>
                        <label for="ticket-title" class="block text-sm font-semibold text-gray-700 mb-1.5"><?php _e('Title', 'commercetickettingapis'); ?></label>
                        <input type="text" id="ticket-title" name="title" required
                               class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:border-primary"
                               placeholder="<?php esc_attr_e('Brief summary of your issue', 'commercetickettingapis'); ?>">
                    </div>

                    <div>
                        <label for="ticket-description" class="block text-sm font-semibold text-gray-700 mb-1.5"><?php _e('Description', 'commercetickettingapis'); ?></label>
                        <textarea id="ticket-description" name="description" rows="5" required
                                  class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:border-primary"
                                  placeholder="<?php esc_attr_e('Provide details about your issue...', 'commercetickettingapis'); ?>"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="ticket-priority" class="block text-sm font-semibold text-gray-700 mb-1.5"><?php _e('Priority', 'commercetickettingapis'); ?></label>
                            <select id="ticket-priority" name="priority"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:border-primary">
                                <option value="low"><?php _e('Low', 'commercetickettingapis'); ?></option>
                                <option value="medium" selected><?php _e('Medium', 'commercetickettingapis'); ?></option>
                                <option value="high"><?php _e('High', 'commercetickettingapis'); ?></option>
                                <option value="critical"><?php _e('Critical', 'commercetickettingapis'); ?></option>
                            </select>
                        </div>

                        <div>
                            <label for="ticket-category" class="block text-sm font-semibold text-gray-700 mb-1.5"><?php _e('Category', 'commercetickettingapis'); ?></label>
                            <select id="ticket-category" name="category_id"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:border-primary">
                                <option value=""><?php _e('Select category', 'commercetickettingapis'); ?></option>
                                <?php $cats = commerce_get_categories(); ?>
                                <?php foreach ($cats as $cat) : ?>
                                    <option value="<?php echo esc_attr($cat->id); ?>"><?php echo esc_html($cat->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="ticket-department" class="block text-sm font-semibold text-gray-700 mb-1.5"><?php _e('Department', 'commercetickettingapis'); ?></label>
                            <select id="ticket-department" name="department_id"
                                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:border-primary">
                                <option value=""><?php _e('Select department', 'commercetickettingapis'); ?></option>
                                <?php $depts = commerce_get_departments(); ?>
                                <?php foreach ($depts as $dept) : ?>
                                    <option value="<?php echo esc_attr($dept->id); ?>"><?php echo esc_html($dept->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="ticket-form-feedback" class="hidden"></div>

                    <button type="submit" class="btn btn-primary w-full justify-center">
                        <?php _e('Submit Ticket', 'commercetickettingapis'); ?>
                    </button>
                </form>

                <script>
                document.getElementById('tm-submit-ticket-form')?.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const feedback = document.getElementById('ticket-form-feedback');
                    feedback.className = 'hidden';
                    const btn = this.querySelector('button[type="submit"]');
                    btn.disabled = true;
                    btn.textContent = '<?php _e('Submitting...', 'commercetickettingapis'); ?>';

                    try {
                        const res = await fetch('<?php echo esc_url_raw(rest_url('commerce-ticketing/v1/tickets')); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                            },
                            body: JSON.stringify({
                                title: document.getElementById('ticket-title').value,
                                description: document.getElementById('ticket-description').value,
                                priority: document.getElementById('ticket-priority').value,
                                category_id: document.getElementById('ticket-category').value || null,
                                department_id: document.getElementById('ticket-department').value || null
                            })
                        });

                        const data = await res.json();
                        if (res.ok) {
                            feedback.className = 'p-4 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700';
                            feedback.textContent = '<?php _e('Ticket submitted successfully! Your ticket key: ', 'commercetickettingapis'); ?>' + (data.ticket_key || '');
                            this.reset();
                        } else {
                            feedback.className = 'p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700';
                            feedback.textContent = data.message || '<?php _e('Submission failed. Please try again.', 'commercetickettingapis'); ?>';
                        }
                    } catch (err) {
                        feedback.className = 'p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700';
                        feedback.textContent = '<?php _e('Network error. Please try again.', 'commercetickettingapis'); ?>';
                    }

                    feedback.classList.remove('hidden');
                    btn.disabled = false;
                    btn.textContent = '<?php _e('Submit Ticket', 'commercetickettingapis'); ?>';
                });
                </script>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
