<?php
/**
 * Template Name: Login
 * Description: User sign-in page with Google + email/password.
 *
 * @package toolscodex
 */
get_header();
?>

<main id="main-content">
    <section class="tc-auth-page">
        <div class="tc-auth-grid"></div>

        <div class="tc-auth-card">
            <div class="tc-auth-card__header">
                <div class="tc-auth-card__logo"><i class="fas fa-sign-in-alt" aria-hidden="true"></i></div>
                <h1>Welcome Back</h1>
                <p>Sign in to access your bookmarks, upvotes, and reviews.</p>
            </div>

            <!-- Error / Success banners -->
            <div class="tc-auth-error-banner" id="tcAuthError">
                <i class="fas fa-exclamation-circle"></i>
                <span id="tcAuthErrorMsg"></span>
            </div>
            <div class="tc-auth-success-banner" id="tcAuthSuccess">
                <i class="fas fa-check-circle"></i>
                <span id="tcAuthSuccessMsg"></span>
            </div>

            <!-- Google Sign-In -->
            <button type="button" class="tc-auth-google" id="tcGoogleLogin">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </button>

            <div class="tc-auth-divider"><span>or sign in with email</span></div>

            <!-- Login Form -->
            <form id="tcLoginForm" novalidate>
                <div class="tc-auth-field">
                    <label for="tcLoginEmail">Email Address</label>
                    <input type="email" id="tcLoginEmail" placeholder="you@example.com" required autocomplete="email">
                    <div class="tc-auth-field__error" id="tcLoginEmailErr"></div>
                </div>

                <div class="tc-auth-field tc-auth-field--password">
                    <label for="tcLoginPass">Password</label>
                    <input type="password" id="tcLoginPass" placeholder="Enter your password" required autocomplete="current-password">
                    <button type="button" class="tc-auth-pass-toggle" tabindex="-1" aria-label="Toggle password"><i class="fas fa-eye"></i></button>
                    <div class="tc-auth-field__error" id="tcLoginPassErr"></div>
                </div>

                <div class="tc-auth-options">
                    <label class="tc-auth-remember">
                        <input type="checkbox" id="tcRememberMe" checked>
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="tc-auth-forgot" id="tcForgotPassword">Forgot password?</a>
                </div>

                <button type="submit" class="tc-auth-submit" id="tcLoginBtn">
                    <span class="tc-auth-submit__text">Sign In</span>
                    <div class="tc-spinner"></div>
                </button>
            </form>

            <div class="tc-auth-footer">
                <p>Don't have an account? <a href="<?php echo esc_url(home_url('/sign-up/')); ?>">Sign Up</a></p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
