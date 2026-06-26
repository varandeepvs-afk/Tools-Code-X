<?php
/**
 * Data file for AI Categories overview page.
 *
 * Extracted from functions.php to reduce code bloat.
 * 
 * @package toolscodex
 */

/**
 * Returns grouped category data for server-side rendering.
 * Each group has a name, icon, accent colour, and an array of categories.
 */
function toolscodex_get_category_groups()
{
    $groups = array(
        array(
            'name'    => 'AI Writing & Content',
            'icon'    => 'fa-pen-fancy',
            'accent'  => '#4F46E5',
            'categories' => array(
                array('name' => 'AI Writing Assistants', 'slug' => 'ai-writing-tools', 'icon' => 'fa-pencil-alt', 'count' => 68, 'desc' => 'Generate blog posts, ad copy, and marketing content with AI-powered writing tools.'),
                array('name' => 'AI SEO & Content Optimization', 'slug' => 'ai-seo-tools', 'icon' => 'fa-search', 'count' => 37, 'desc' => 'Optimize content for search engines with AI keyword research and analysis.'),
                array('name' => 'AI Summarizers', 'slug' => 'ai-summarizers', 'icon' => 'fa-compress-alt', 'count' => 42, 'desc' => 'Condense long articles, documents, and research papers instantly.'),
                array('name' => 'AI Storytelling & Fiction', 'slug' => 'ai-storytelling', 'icon' => 'fa-book-open', 'count' => 28, 'desc' => 'Create compelling narratives, fiction, and creative writing with AI.'),
                array('name' => 'AI Grammar & Editing', 'slug' => 'ai-grammar-tools', 'icon' => 'fa-spell-check', 'count' => 31, 'desc' => 'Correct grammar, improve clarity, and polish your writing automatically.'),
                array('name' => 'AI Translation', 'slug' => 'ai-translation', 'icon' => 'fa-language', 'count' => 24, 'desc' => 'Translate text across 100+ languages with natural-sounding AI.'),
            )
        ),
        array(
            'name'    => 'AI Image & Art',
            'icon'    => 'fa-palette',
            'accent'  => '#ffffff',
            'categories' => array(
                array('name' => 'AI Image Generators', 'slug' => 'ai-image-generators', 'icon' => 'fa-image', 'count' => 85, 'desc' => 'Generate stunning images from text prompts using diffusion models.'),
                array('name' => 'AI Art & Illustrations', 'slug' => 'ai-art-tools', 'icon' => 'fa-paint-brush', 'count' => 52, 'desc' => 'Create digital art, illustrations, and concept designs with AI.'),
                array('name' => 'AI Photo Editing', 'slug' => 'ai-photo-editing', 'icon' => 'fa-magic', 'count' => 64, 'desc' => 'Remove backgrounds, upscale images, and enhance photos automatically.'),
                array('name' => 'AI Avatars & Portraits', 'slug' => 'ai-avatars', 'icon' => 'fa-user-circle', 'count' => 33, 'desc' => 'Generate realistic or stylized avatars and profile pictures.'),
                array('name' => 'AI Logo Design', 'slug' => 'ai-logo-design', 'icon' => 'fa-crown', 'count' => 19, 'desc' => 'Create professional logos and brand identities in seconds.'),
                array('name' => 'AI 3D Modeling', 'slug' => 'ai-3d-modeling', 'icon' => 'fa-cube', 'count' => 27, 'desc' => 'Generate 3D models, textures, and environments from text or images.'),
            )
        ),
        array(
            'name'    => 'AI Video & Animation',
            'icon'    => 'fa-film',
            'accent'  => '#2563eb',
            'categories' => array(
                array('name' => 'AI Video Generators', 'slug' => 'ai-video-generators', 'icon' => 'fa-video', 'count' => 71, 'desc' => 'Create videos from text prompts, images, or existing footage.'),
                array('name' => 'AI Video Editors', 'slug' => 'ai-video-editors', 'icon' => 'fa-cut', 'count' => 58, 'desc' => 'Edit, trim, and enhance videos with intelligent AI assistance.'),
                array('name' => 'AI Text-to-Video', 'slug' => 'ai-text-to-video', 'icon' => 'fa-play-circle', 'count' => 34, 'desc' => 'Convert written scripts into fully rendered video content.'),
                array('name' => 'AI Video Repurposing', 'slug' => 'ai-video-repurposing', 'icon' => 'fa-recycle', 'count' => 22, 'desc' => 'Turn long-form videos into short clips optimized for social media.'),
            )
        ),
        array(
            'name'    => 'AI Audio & Music',
            'icon'    => 'fa-headphones',
            'accent'  => '#8B5CF6',
            'categories' => array(
                array('name' => 'AI Music Generation', 'slug' => 'ai-music-generation', 'icon' => 'fa-music', 'count' => 46, 'desc' => 'Compose original songs, soundtracks, and beats with AI.'),
                array('name' => 'AI Text-to-Speech', 'slug' => 'ai-text-to-speech', 'icon' => 'fa-volume-up', 'count' => 53, 'desc' => 'Convert text into natural-sounding speech in 100+ voices.'),
                array('name' => 'AI Voice Cloning', 'slug' => 'ai-voice-cloning', 'icon' => 'fa-microphone', 'count' => 21, 'desc' => 'Clone voices for professional narration and content creation.'),
                array('name' => 'AI Audio Editing', 'slug' => 'ai-audio-editing', 'icon' => 'fa-sliders-h', 'count' => 32, 'desc' => 'Remove noise, enhance audio quality, and edit recordings.'),
                array('name' => 'AI Transcription', 'slug' => 'ai-transcription', 'icon' => 'fa-closed-captioning', 'count' => 38, 'desc' => 'Transcribe audio and video into accurate text in real-time.'),
            )
        ),
        array(
            'name'    => 'AI Coding & Development',
            'icon'    => 'fa-code',
            'accent'  => '#06B6D4',
            'categories' => array(
                array('name' => 'AI Coding Assistants', 'slug' => 'ai-coding-assistants', 'icon' => 'fa-laptop-code', 'count' => 62, 'desc' => 'Get intelligent code completions, debugging, and refactoring help.'),
                array('name' => 'AI Developer Tools', 'slug' => 'ai-developer-tools', 'icon' => 'fa-terminal', 'count' => 74, 'desc' => 'APIs, SDKs, and infrastructure tools for building AI applications.'),
                array('name' => 'AI No-Code / Low-Code', 'slug' => 'ai-no-code', 'icon' => 'fa-puzzle-piece', 'count' => 48, 'desc' => 'Build apps and automations without writing a single line of code.'),
                array('name' => 'AI Website Builders', 'slug' => 'ai-website-builders', 'icon' => 'fa-globe', 'count' => 35, 'desc' => 'Generate complete websites from descriptions with AI design.'),
                array('name' => 'LLM Models & APIs', 'slug' => 'llm-models-apis', 'icon' => 'fa-brain', 'count' => 56, 'desc' => 'Access and compare large language models from OpenAI, Anthropic, Google, and more.'),
            )
        ),
        array(
            'name'    => 'AI Design & Creative',
            'icon'    => 'fa-wand-magic-sparkles',
            'accent'  => '#D946EF',
            'categories' => array(
                array('name' => 'AI Graphic Design', 'slug' => 'ai-graphic-design', 'icon' => 'fa-object-group', 'count' => 44, 'desc' => 'Create social media graphics, banners, and marketing visuals.'),
                array('name' => 'AI Presentation Tools', 'slug' => 'ai-presentation-tools', 'icon' => 'fa-desktop', 'count' => 26, 'desc' => 'Generate professional presentations and slide decks in minutes.'),
                array('name' => 'AI UI/UX Design', 'slug' => 'ai-ui-ux-design', 'icon' => 'fa-vector-square', 'count' => 31, 'desc' => 'Design user interfaces and prototypes with AI-powered tools.'),
                array('name' => 'AI Color & Typography', 'slug' => 'ai-color-typography', 'icon' => 'fa-fill-drip', 'count' => 15, 'desc' => 'Generate color palettes and font pairings for any design project.'),
            )
        ),
        array(
            'name'    => 'AI Productivity & Workflows',
            'icon'    => 'fa-bolt',
            'accent'  => '#10B981',
            'categories' => array(
                array('name' => 'AI Productivity Tools', 'slug' => 'ai-productivity', 'icon' => 'fa-rocket', 'count' => 82, 'desc' => 'Supercharge your workflow with AI-powered organization and task management.'),
                array('name' => 'AI Automation', 'slug' => 'ai-automation', 'icon' => 'fa-cogs', 'count' => 56, 'desc' => 'Automate repetitive tasks and build intelligent workflows.'),
                array('name' => 'AI Email Tools', 'slug' => 'ai-email-tools', 'icon' => 'fa-envelope', 'count' => 29, 'desc' => 'Write, schedule, and optimize emails with AI assistance.'),
                array('name' => 'AI Note-Taking', 'slug' => 'ai-note-taking', 'icon' => 'fa-sticky-note', 'count' => 23, 'desc' => 'Capture, organize, and search notes with intelligent AI features.'),
                array('name' => 'AI Calendar & Scheduling', 'slug' => 'ai-scheduling', 'icon' => 'fa-calendar-alt', 'count' => 18, 'desc' => 'Optimize your schedule and manage meetings with AI.'),
            )
        ),
        array(
            'name'    => 'AI Business & Marketing',
            'icon'    => 'fa-chart-line',
            'accent'  => '#F59E0B',
            'categories' => array(
                array('name' => 'AI Marketing Tools', 'slug' => 'ai-marketing', 'icon' => 'fa-bullhorn', 'count' => 67, 'desc' => 'Create campaigns, analyze audiences, and optimize marketing with AI.'),
                array('name' => 'AI Social Media', 'slug' => 'ai-social-media', 'icon' => 'fa-share-alt', 'count' => 54, 'desc' => 'Schedule posts, generate captions, and grow your social presence.'),
                array('name' => 'AI Sales & CRM', 'slug' => 'ai-sales-crm', 'icon' => 'fa-handshake', 'count' => 38, 'desc' => 'Boost conversions with AI-powered lead scoring and sales automation.'),
                array('name' => 'AI E-commerce', 'slug' => 'ai-ecommerce', 'icon' => 'fa-shopping-cart', 'count' => 42, 'desc' => 'Optimize product listings, pricing, and customer experience.'),
                array('name' => 'AI Finance & Analytics', 'slug' => 'ai-finance', 'icon' => 'fa-chart-pie', 'count' => 31, 'desc' => 'Analyze financial data, forecast trends, and manage budgets.'),
                array('name' => 'AI Customer Support', 'slug' => 'ai-customer-support', 'icon' => 'fa-headset', 'count' => 29, 'desc' => 'Deploy intelligent chatbots and automated support systems.'),
            )
        ),
        array(
            'name'    => 'AI Chatbots & Assistants',
            'icon'    => 'fa-robot',
            'accent'  => '#6366F1',
            'categories' => array(
                array('name' => 'AI Chatbots', 'slug' => 'ai-chatbots', 'icon' => 'fa-comments', 'count' => 58, 'desc' => 'Build and deploy conversational AI chatbots for any platform.'),
                array('name' => 'AI Personal Assistants', 'slug' => 'ai-personal-assistants', 'icon' => 'fa-user-astronaut', 'count' => 44, 'desc' => 'Get AI help for daily tasks, research, and decision making.'),
                array('name' => 'AI Agents', 'slug' => 'ai-agents', 'icon' => 'fa-network-wired', 'count' => 39, 'desc' => 'Autonomous AI agents that reason, plan, and complete complex tasks.'),
                array('name' => 'AI Search Engines', 'slug' => 'ai-search-engines', 'icon' => 'fa-search-plus', 'count' => 22, 'desc' => 'Search the web with AI-powered citations and real-time answers.'),
            )
        ),
        array(
            'name'    => 'AI Education & Research',
            'icon'    => 'fa-graduation-cap',
            'accent'  => '#0EA5E9',
            'categories' => array(
                array('name' => 'AI Education Tools', 'slug' => 'ai-education', 'icon' => 'fa-chalkboard-teacher', 'count' => 55, 'desc' => 'Personalized learning, tutoring, and study aids powered by AI.'),
                array('name' => 'AI Research & Science', 'slug' => 'ai-research', 'icon' => 'fa-flask', 'count' => 36, 'desc' => 'Accelerate academic research with AI literature review and analysis.'),
                array('name' => 'AI Data & Analytics', 'slug' => 'ai-data-analytics', 'icon' => 'fa-database', 'count' => 41, 'desc' => 'Analyze datasets, generate visualizations, and discover insights.'),
                array('name' => 'AI Detection Tools', 'slug' => 'ai-detection', 'icon' => 'fa-shield-alt', 'count' => 28, 'desc' => 'Detect AI-generated text, images, and deepfakes.'),
            )
        ),
        array(
            'name'    => 'AI Human Resources',
            'icon'    => 'fa-users',
            'accent'  => '#14B8A6',
            'categories' => array(
                array('name' => 'AI Hiring & Recruitment', 'slug' => 'ai-recruitment', 'icon' => 'fa-user-plus', 'count' => 34, 'desc' => 'Screen resumes, source candidates, and streamline hiring with AI.'),
                array('name' => 'AI HR Management', 'slug' => 'ai-hr-management', 'icon' => 'fa-id-badge', 'count' => 27, 'desc' => 'Manage employee engagement, performance, and workplace analytics.'),
            )
        ),
        array(
            'name'    => 'AI Entertainment & Lifestyle',
            'icon'    => 'fa-gamepad',
            'accent'  => '#EF4444',
            'categories' => array(
                array('name' => 'AI Games & Fun', 'slug' => 'ai-games', 'icon' => 'fa-dice', 'count' => 31, 'desc' => 'AI-powered games, interactive experiences, and entertainment.'),
                array('name' => 'AI Fashion & Style', 'slug' => 'ai-fashion', 'icon' => 'fa-tshirt', 'count' => 18, 'desc' => 'Virtual try-ons, outfit recommendations, and fashion design.'),
                array('name' => 'AI Travel & Lifestyle', 'slug' => 'ai-travel', 'icon' => 'fa-plane', 'count' => 22, 'desc' => 'Plan trips, discover destinations, and get personalized itineraries.'),
                array('name' => 'AI Health & Wellness', 'slug' => 'ai-health', 'icon' => 'fa-heartbeat', 'count' => 26, 'desc' => 'Fitness tracking, mental health support, and medical information.'),
            )
        ),
        array(
            'name'    => 'AI Industry & Specialized',
            'icon'    => 'fa-industry',
            'accent'  => '#64748B',
            'categories' => array(
                array('name' => 'AI Real Estate', 'slug' => 'ai-real-estate', 'icon' => 'fa-building', 'count' => 19, 'desc' => 'Property valuations, virtual staging, and market analysis.'),
                array('name' => 'AI Legal Tools', 'slug' => 'ai-legal', 'icon' => 'fa-gavel', 'count' => 16, 'desc' => 'Contract review, legal research, and compliance automation.'),
                array('name' => 'AI Healthcare', 'slug' => 'ai-healthcare', 'icon' => 'fa-hospital', 'count' => 23, 'desc' => 'Medical imaging, diagnostics, and clinical decision support.'),
                array('name' => 'AI Robotics & IoT', 'slug' => 'ai-robotics', 'icon' => 'fa-microchip', 'count' => 21, 'desc' => 'AI-powered robots, smart devices, and IoT integrations.'),
            )
        )
    );
    return apply_filters('toolscodex_category_groups', $groups);
}



