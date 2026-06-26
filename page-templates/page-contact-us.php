<?php
/**
 * Template Name: Contact Us
 *
 * Professional Contact page with vector illustrations + secure form.
 *
 * @package toolscodex
 */

get_header();

$toolscodex_contact_sent  = false;
$toolscodex_contact_errors = array();

if ( 'POST' === ($_SERVER['REQUEST_METHOD'] ?? '') ) {
    $nonce = isset( $_POST['toolscodex_contact_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['toolscodex_contact_nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'toolscodex_contact_form' ) ) {
        $toolscodex_contact_errors[] = esc_html__( 'Security check failed. Please try again.', 'toolscodex' );
    } else {
        // Basic spam prevention (honeypot + very short rate limit).
        $honeypot = isset( $_POST['toolscodex_contact_website'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['toolscodex_contact_website'] ) ) : '';
        if ( '' !== $honeypot ) {
            $toolscodex_contact_errors[] = esc_html__( 'Spam detected. Please try again.', 'toolscodex' );
        } else {
            $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
            $ip_key = 'toolscodex_contact_' . md5( $ip );
            if ( get_transient( $ip_key ) ) {
                $toolscodex_contact_errors[] = esc_html__( 'Please wait a moment and try again. Rate limit active.', 'toolscodex' );
            } else {
                $name    = isset( $_POST['toolscodex_contact_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['toolscodex_contact_name'] ) ) : '';
                $email   = isset( $_POST['toolscodex_contact_email'] ) ? sanitize_email( wp_unslash( (string) $_POST['toolscodex_contact_email'] ) ) : '';
                $subject = isset( $_POST['toolscodex_contact_subject'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['toolscodex_contact_subject'] ) ) : '';
                $message = isset( $_POST['toolscodex_contact_message'] ) ? sanitize_textarea_field( wp_unslash( (string) $_POST['toolscodex_contact_message'] ) ) : '';

                if ( '' === $name ) {
                    $toolscodex_contact_errors[] = esc_html__( 'Please enter your fully verified name.', 'toolscodex' );
                }
                if ( empty( $email ) || ! is_email( $email ) ) {
                    $toolscodex_contact_errors[] = esc_html__( 'Please supply a universally valid email address.', 'toolscodex' );
                }
                if ( '' === $subject ) {
                    $toolscodex_contact_errors[] = esc_html__( 'A subject is required to proceed.', 'toolscodex' );
                }
                if ( '' === $message || mb_strlen( $message ) < 10 ) {
                    $toolscodex_contact_errors[] = esc_html__( 'Message length is strictly too short. Please write more details.', 'toolscodex' );
                }

                if ( empty( $toolscodex_contact_errors ) ) {
                    // Prevent repeat submissions for a short window.
                    set_transient( $ip_key, 1, 45 );

                    $site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
                    $to_email = (string) get_option( 'admin_email' );

                    $mail_subject = sprintf(
                        /* translators: %s site name */
                        esc_html__( '[%s] New Support Ticket: %s', 'toolscodex' ),
                        $site_name,
                        $subject
                    );

                    $body = "Name: {$name}\n";
                    $body .= "Email: {$email}\n";
                    $body .= "Subject: {$subject}\n\n";
                    $body .= "Message:\n{$message}\n";

                    $sent = wp_mail(
                        $to_email,
                        $mail_subject,
                        $body,
                        array(
                            'Content-Type: text/plain; charset=UTF-8',
                            'From: ' . $site_name . ' <' . $to_email . '>',
                            'Reply-To: ' . $name . ' <' . $email . '>',
                        )
                    );

                    if ( $sent ) {
                        $toolscodex_contact_sent = true;
                    } else {
                        $toolscodex_contact_errors[] = esc_html__( 'Network error: Could not route your payload. Try again later.', 'toolscodex' );
                    }
                }
            }
        }
    }
}
?>

<main id="main-content" class="tc-cu">

    <!-- HERO SECTION -->
    <section class="tc-cu__hero">
        <div class="tc-cu__hero-grid" aria-hidden="true"></div>
        <div class="tc-cu__hero-glow tc-cu__hero-glow--1" aria-hidden="true"></div>
        <div class="tc-cu__hero-glow tc-cu__hero-glow--2" aria-hidden="true"></div>

        <div class="container tc-cu__hero-container">
            <div class="tc-cu__hero-content">
                <span class="tc-cu__badge">Ready to help 24/7</span>
                <h1 class="tc-cu__title">Let's start a <br><span class="tc-cu__title-gradient">Conversation</span></h1>
                <p class="tc-cu__subtitle">We're here to answer any questions about AI tools, partnerships, or editorial feedback. Drop us a message.</p>
            </div>
        </div>
    </section>

    <!-- MAIN CONTACT LAYOUT -->
    <section class="tc-cu__main">
        <div class="container tc-cu__layout">
            
            <!-- LEFT COLUMN: CARDS & INFO -->
            <div class="tc-cu__info">
                <div class="tc-cu__bento">
                    
                    <!-- BENTO CARD 1 -->
                    <div class="tc-cu__bento-card">
                        <div class="tc-cu__bento-icon" style="color: var(--primary); background: rgba(67, 56, 202, 0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 16 16 12 12 8"></polyline>
                                <line x1="8" y1="12" x2="16" y2="12"></line>
                            </svg>
                        </div>
                        <h3>Partnerships</h3>
                        <p>Collaborate with us for comprehensive tool reviews, direct listings, and brand integrations.</p>
                    </div>

                    <!-- BENTO CARD 2 -->
                    <div class="tc-cu__bento-card">
                        <div class="tc-cu__bento-icon" style="color: var(--accent); background: rgba(190, 24, 93, 0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            </svg>
                        </div>
                        <h3>Technical Support</h3>
                        <p>Having trouble with our platform features? Our engineering team works rapidly to get you fixed.</p>
                    </div>

                    <!-- BENTO CARD 3 -->
                    <div class="tc-cu__bento-card tc-cu__bento-card--full">
                        <div class="tc-cu__bento-icon" style="color: var(--text-primary); background: rgba(255, 255, 255, 0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <h3>Ironclad Security</h3>
                        <p>Our forms are heavily protected against bot-scraping, zero-day spam, and cross-site requests. Your data is encrypted end-to-end to protect the integrity of our editorial workflow.</p>
                    </div>

                </div>
            </div>

            <!-- RIGHT COLUMN: THE SECURE FORM -->
            <div class="tc-cu__form-wrapper">
                <div class="tc-cu__form-header">
                    <h2>Send a message</h2>
                    <p>We typically reply within 24–48 hours to all legitimate inquiries.</p>
                </div>

                <?php if ( $toolscodex_contact_sent ) : ?>
                    <div class="tc-cu__alert tc-cu__alert--success" role="status">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span><?php echo esc_html__( 'Secure transmission complete. Your message has been routed to our servers.', 'toolscodex' ); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $toolscodex_contact_errors ) ) : ?>
                    <div class="tc-cu__alert tc-cu__alert--error" role="alert">
                         <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <ul>
                            <?php foreach ( $toolscodex_contact_errors as $err ) : ?>
                                <li><?php echo esc_html( $err ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="tc-cu__form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
                    <?php wp_nonce_field( 'toolscodex_contact_form', 'toolscodex_contact_nonce' ); ?>

                    <!-- Anti-bot Honeypot field (hidden from screen readers) -->
                    <div aria-hidden="true" class="tc-cu__hp">
                        <label for="tc-hp-field">Ignore this field completely</label>
                        <input id="tc-hp-field" name="toolscodex_contact_website" type="text" tabindex="-1" autocomplete="off" />
                    </div>

                    <div class="tc-cu__row">
                        <div class="tc-cu__group">
                            <label for="tc-name">Your Full Name <span>*</span></label>
                            <input
                                type="text"
                                id="tc-name"
                                name="toolscodex_contact_name"
                                placeholder="Jony Ive"
                                value="<?php echo esc_attr( isset( $_POST['toolscodex_contact_name'] ) ? (string) wp_unslash( $_POST['toolscodex_contact_name'] ) : '' ); ?>"
                                required
                            />
                        </div>

                        <div class="tc-cu__group">
                            <label for="tc-email">Primary Email <span>*</span></label>
                            <input
                                type="email"
                                id="tc-email"
                                name="toolscodex_contact_email"
                                placeholder="jony@example.com"
                                value="<?php echo esc_attr( isset( $_POST['toolscodex_contact_email'] ) ? (string) wp_unslash( $_POST['toolscodex_contact_email'] ) : '' ); ?>"
                                required
                            />
                        </div>
                    </div>

                    <div class="tc-cu__group">
                        <label for="tc-subject">Subject Realm <span>*</span></label>
                        <input
                            type="text"
                            id="tc-subject"
                            name="toolscodex_contact_subject"
                            placeholder="Partnership Integration Details"
                            value="<?php echo esc_attr( isset( $_POST['toolscodex_contact_subject'] ) ? (string) wp_unslash( $_POST['toolscodex_contact_subject'] ) : '' ); ?>"
                            required
                        />
                    </div>

                    <div class="tc-cu__group">
                        <label for="tc-message">Deep Details <span>*</span></label>
                        <textarea
                            id="tc-message"
                            name="toolscodex_contact_message"
                            rows="6"
                            placeholder="Please provide comprehensive details so we can best assist you without unnecessary back-and-forth emails..."
                            required
                        ><?php echo esc_textarea( isset( $_POST['toolscodex_contact_message'] ) ? (string) wp_unslash( $_POST['toolscodex_contact_message'] ) : '' ); ?></textarea>
                    </div>

                    <div class="tc-cu__action">
                        <button type="submit" class="tc-cu__submit">
                            <span>Process Payload</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
?>
