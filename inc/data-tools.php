<?php
/**
 * Data file for AI Tools & Reviews
 *
 * Extracted from functions.php to reduce code bloat.
 * 
 * @package toolscodex
 */

/**
 * Filter to provide the 60 AI tools data for Server-Side Rendering (SSR).
 */
function tc_supply_ai_tools_data($tools)
{
    $data = array(
        array('id' => 1, 'name' => 'ChatGPT Plus', 'category' => 'Writing', 'price' => '$20/month', 'status' => 'paid', 'likes' => 52, 'description' => 'Access to GPT-4o & GPT-4', 'platforms' => array('Web')),
        array('id' => 2, 'name' => 'Midjourney', 'category' => 'Image', 'price' => '$30/month', 'status' => 'paid', 'likes' => 49, 'description' => 'Photorealistic Image Generation', 'platforms' => array('Web')),
        array('id' => 3, 'name' => 'Claude 3.7', 'category' => 'Coding', 'price' => 'Free', 'status' => 'free', 'likes' => 45, 'description' => '1M+ Context Window', 'platforms' => array('Web')),
        array('id' => 4, 'name' => 'GitHub Copilot', 'category' => 'Coding', 'price' => '$10/month', 'status' => 'paid', 'likes' => 48, 'description' => 'Real-time Code Suggestions', 'platforms' => array('Web')),
        array('id' => 5, 'name' => 'Runway ML', 'category' => 'Video', 'price' => '$28/month', 'status' => 'paid', 'likes' => 38, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 6, 'name' => 'Grammarly', 'category' => 'Writing', 'price' => 'Free', 'status' => 'free', 'likes' => 40, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 7, 'name' => 'Jasper AI', 'category' => 'Writing', 'price' => '$27/month', 'status' => 'paid', 'likes' => 24, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 8, 'name' => 'Leonardo AI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 41, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 9, 'name' => 'Descript', 'category' => 'Video', 'price' => '$24/month', 'status' => 'paid', 'likes' => 33, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 10, 'name' => 'Synthesia', 'category' => 'Video', 'price' => '$28/month', 'status' => 'paid', 'likes' => 30, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 11, 'name' => 'Perplexity AI', 'category' => 'Writing', 'price' => 'Free', 'status' => 'free', 'likes' => 46, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 12, 'name' => 'Copy.ai', 'category' => 'Writing', 'price' => '$49/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 13, 'name' => 'Figma AI', 'category' => 'Design', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 14, 'name' => 'Adobe Firefly', 'category' => 'Design', 'price' => '$4.99/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 15, 'name' => 'Canva AI', 'category' => 'Design', 'price' => '$13/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 16, 'name' => 'Beautiful.ai', 'category' => 'Design', 'price' => '$14.99/month', 'status' => 'paid', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 17, 'name' => 'Notion AI', 'category' => 'Productivity', 'price' => '$8/month', 'status' => 'paid', 'likes' => 28, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 18, 'name' => 'Zapier', 'category' => 'Productivity', 'price' => '$19.99/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 19, 'name' => 'Suno AI', 'category' => 'Audio', 'price' => 'Free', 'status' => 'free', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 20, 'name' => 'Eleven Labs', 'category' => 'Audio', 'price' => '$11/month', 'status' => 'paid', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 21, 'name' => 'Murf AI', 'category' => 'Audio', 'price' => '$14/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 22, 'name' => 'Soundraw', 'category' => 'Audio', 'price' => '$9.99/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 23, 'name' => 'Gamma App', 'category' => 'Productivity', 'price' => 'Free', 'status' => 'free', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 24, 'name' => 'Tome', 'category' => 'Productivity', 'price' => 'Free', 'status' => 'free', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 25, 'name' => 'Cohere', 'category' => 'Coding', 'price' => '$25/month', 'status' => 'paid', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 26, 'name' => 'Tabnine', 'category' => 'Coding', 'price' => '$12/month', 'status' => 'paid', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 27, 'name' => 'Hugging Face', 'category' => 'Coding', 'price' => 'Free', 'status' => 'free', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 28, 'name' => 'Stability AI', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 29, 'name' => 'Replicate', 'category' => 'Coding', 'price' => 'Free', 'status' => 'free', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 30, 'name' => 'D-ID', 'category' => 'Video', 'price' => '$14/month', 'status' => 'paid', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 31, 'name' => 'InVideo', 'category' => 'Video', 'price' => '$25/month', 'status' => 'paid', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 32, 'name' => 'Typeform AI', 'category' => 'Productivity', 'price' => '$35/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 33, 'name' => 'Webflow AI', 'category' => 'Design', 'price' => '$14/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 34, 'name' => 'Durable AI', 'category' => 'Design', 'price' => '$12/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 35, 'name' => 'Framer AI', 'category' => 'Design', 'price' => '$15/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 36, 'name' => 'Gemini Pro', 'category' => 'Writing', 'price' => 'Free', 'status' => 'free', 'free_plan' => '', 'likes' => 1, 'description' => 'Google\'s advanced multimodal AI model with reasoning, coding, and creative writing capabilities.', 'platforms' => array('Web', 'Mac')),
        array('id' => 37, 'name' => 'Cursor AI', 'category' => 'Coding', 'price' => '$20/month', 'status' => 'paid', 'likes' => 44, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 38, 'name' => 'Otter.ai', 'category' => 'Productivity', 'price' => '$10/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 9, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 39, 'name' => 'Luma AI', 'category' => 'Video', 'price' => 'Free', 'status' => 'free', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 40, 'name' => 'Writesonic', 'category' => 'Writing', 'price' => '$16/month', 'status' => 'paid', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 41, 'name' => 'Pika Labs', 'category' => 'Video', 'price' => 'Free', 'status' => 'free', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 42, 'name' => 'Ideogram', 'category' => 'Image', 'price' => '$8/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 36, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 43, 'name' => 'Codeium', 'category' => 'Coding', 'price' => 'Free', 'status' => 'free', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 44, 'name' => 'Krisp', 'category' => 'Audio', 'price' => '$8/mo', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 6, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 45, 'name' => 'Loom AI', 'category' => 'Productivity', 'price' => '$12.50/month', 'status' => 'paid', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 46, 'name' => 'Krea AI', 'category' => 'Image', 'price' => '$30/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 29, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 47, 'name' => 'Riverside', 'category' => 'Audio', 'price' => '$15/month', 'status' => 'paid', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 48, 'name' => 'Vercel v0', 'category' => 'Coding', 'price' => '$20/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 32, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 49, 'name' => 'Motion', 'category' => 'Productivity', 'price' => '$19/month', 'status' => 'paid', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 50, 'name' => 'Flair AI', 'category' => 'Design', 'price' => '$10/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 51, 'name' => 'Heygen', 'category' => 'Video', 'price' => '$24/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 52, 'name' => 'Speechify', 'category' => 'Audio', 'price' => '$11.58/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 53, 'name' => 'Lovable', 'category' => 'Coding', 'price' => '$20/month', 'status' => 'paid', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 54, 'name' => 'Surfer SEO', 'category' => 'Writing', 'price' => '$69/month', 'status' => 'paid', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 55, 'name' => 'Playground AI', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 31, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 56, 'name' => 'Replit AI', 'category' => 'Coding', 'price' => '$20/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 26, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 57, 'name' => 'Dola AI', 'category' => 'Productivity', 'price' => 'Free', 'status' => 'free', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 58, 'name' => 'Clipchamp', 'category' => 'Video', 'price' => '$12/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Microsoft\'s AI video editor with text-to-speech, auto captions, and content-aware trimming.', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 59, 'name' => 'Khroma', 'category' => 'Design', 'price' => 'Free', 'status' => 'free', 'likes' => 9, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 60, 'name' => 'Opus Clip', 'category' => 'Video', 'price' => '$15/month', 'status' => 'paid', 'likes' => 23, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 61, 'name' => 'DALL-E 3', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'likes' => 47, 'description' => 'OpenAI\'s flagship image generator integrated with ChatGPT for unparalleled prompt adherence.', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 62, 'name' => 'Stable Diffusion XL', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 43, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 63, 'name' => 'Imagen 2', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 0, 'description' => 'Google\'s advanced text-to-image model providing deeply accurate text rendering and photorealism.', 'platforms' => array('Web', 'Mac')),
        array('id' => 64, 'name' => 'Adobe Firefly Image 2', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 39, 'description' => 'Commercially Safe Generation', 'platforms' => array('Web')),
        array('id' => 65, 'name' => 'Craiyon', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 20, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 66, 'name' => 'NightCafe', 'category' => 'Image', 'price' => '$6/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 22, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 67, 'name' => 'Artbreeder', 'category' => 'Image', 'price' => '$9/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 68, 'name' => 'DeepAI', 'category' => 'Image', 'price' => '$5/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 69, 'name' => 'Fotor AI', 'category' => 'Image', 'price' => '$8.99/month', 'status' => 'paid', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 70, 'name' => 'DreamStudio', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 71, 'name' => 'Wombo Dream', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 72, 'name' => 'StarryAI', 'category' => 'Image', 'price' => '$12/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 73, 'name' => 'Canva Text to Image', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 34, 'description' => 'Native AI image generation seamlessly built into Canva\'s massive design platform.', 'platforms' => array('Web', 'Mac')),
        array('id' => 74, 'name' => 'Jasper Art', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 75, 'name' => 'Copilot Designer', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'free_plan' => '', 'likes' => 35, 'description' => 'Microsoft\'s free image generator powered by the absolute latest DALL-E 3 architecture.', 'platforms' => array('Web')),
        array('id' => 76, 'name' => 'Shutterstock AI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 77, 'name' => 'Freepik AI', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 25, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 78, 'name' => 'Lensa AI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 79, 'name' => 'Picsart AI', 'category' => 'Image', 'price' => '$5/month', 'status' => 'paid', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 80, 'name' => 'Mage.space', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 81, 'name' => 'Lexica.art', 'category' => 'Image', 'price' => '$8/month', 'status' => 'paid', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 82, 'name' => 'Dezgo', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 83, 'name' => 'Tensor.art', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 11, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 84, 'name' => 'PromptBase', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 85, 'name' => 'Scenario.gg', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 86, 'name' => 'Civitai', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 27, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 87, 'name' => 'Clipdrop Image', 'category' => 'Photo Editing', 'price' => '$11/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 88, 'name' => 'Simplified AI', 'category' => 'Image', 'price' => '$9/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 89, 'name' => 'Neural.love', 'category' => 'Photo Editing', 'price' => '$30/month', 'status' => 'paid', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 90, 'name' => 'GetIMG.ai', 'category' => 'Image', 'price' => '$9/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 91, 'name' => 'Hotpot.ai', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 92, 'name' => 'Cutout.pro', 'category' => 'Photo Editing', 'price' => '$5/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 93, 'name' => 'SeaArt.ai', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 9, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 94, 'name' => 'BlueWillow', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 95, 'name' => 'RenderNet', 'category' => 'Image', 'price' => '$9/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 96, 'name' => 'Imagine.art', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 97, 'name' => 'PicFinder', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 98, 'name' => 'PromptHunt', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 99, 'name' => 'Pixelcut', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 100, 'name' => 'Veed.io Image', 'category' => 'Photo Editing', 'price' => '$18/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 101, 'name' => 'Krita AI', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 102, 'name' => 'Prodia', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 103, 'name' => 'AnimeGenius', 'category' => 'Image', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 104, 'name' => 'Yodayo', 'category' => 'Image', 'price' => '$5/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 105, 'name' => 'NovelAI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 106, 'name' => 'Mystic AI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 107, 'name' => 'Recraft', 'category' => 'Image', 'price' => '$20/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 108, 'name' => 'InvokeAI', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 109, 'name' => 'Let\'s Enhance', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 11, 'description' => 'Powerful AI upscaler that also features text-to-image generation capabilities.', 'platforms' => array('Web')),
        array('id' => 110, 'name' => 'VanceAI', 'category' => 'Photo Editing', 'price' => '$4.95/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 111, 'name' => 'Photoroom AI', 'category' => 'Photo Editing', 'price' => '$9.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 112, 'name' => 'Kandinsky', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 113, 'name' => 'PromeAI', 'category' => 'Image', 'price' => '$19/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 114, 'name' => 'Stockimg AI', 'category' => 'Image', 'price' => '$19/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 115, 'name' => 'Artify AI', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 116, 'name' => 'CanvasAI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 117, 'name' => 'DrawBot', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 118, 'name' => 'NeuroPaint', 'category' => 'Image', 'price' => '$12/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 119, 'name' => 'VisionCraft', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 120, 'name' => 'PicGenie', 'category' => 'Photo Editing', 'price' => '$8/month', 'status' => 'paid', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 121, 'name' => 'AutoArt', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 2, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 122, 'name' => 'DeepDreamer', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 6, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 123, 'name' => 'ImagiNet', 'category' => 'Image', 'price' => '$15/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 124, 'name' => 'Sketch2Life', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS')),
        array('id' => 125, 'name' => 'PixelMind', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 126, 'name' => 'ColorAI', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 127, 'name' => 'RenderBot', 'category' => 'Photo Editing', 'price' => '$25/month', 'status' => 'paid', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 128, 'name' => 'SynthArt', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 129, 'name' => 'AIPalette', 'category' => 'Image', 'price' => 'Free', 'status' => 'free', 'likes' => 6, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 130, 'name' => 'BrushAI', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 131, 'name' => 'VectorMind', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 132, 'name' => 'LogoGenius', 'category' => 'Image', 'price' => '$19/month', 'status' => 'paid', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 133, 'name' => 'AvatarAI', 'category' => 'Image', 'price' => '$10/month', 'status' => 'paid', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 134, 'name' => 'PortraitBot', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 135, 'name' => 'StyleTransfer Pro', 'category' => 'Photo Editing', 'price' => '$5/month', 'status' => 'paid', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 136, 'name' => 'Inpaint Magic', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 8, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 137, 'name' => 'Outpaint Pro', 'category' => 'Photo Editing', 'price' => '$12/month', 'status' => 'paid', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 138, 'name' => 'EnhanceAI', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 139, 'name' => 'UpscaleBot', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 140, 'name' => 'RestorationAI', 'category' => 'Photo Editing', 'price' => '$9/month', 'status' => 'paid', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 141, 'name' => 'PhotoFix AI', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows', 'iOS', 'Android')),
        array('id' => 142, 'name' => 'MagicEraser AI', 'category' => 'Photo Editing', 'price' => 'â‚¬14.99/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 143, 'name' => 'BgRemover Pro', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 12, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 144, 'name' => 'ObjectEraser', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 145, 'name' => 'LightFixer', 'category' => 'Photo Editing', 'price' => '$7/month', 'status' => 'paid', 'likes' => 1, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 146, 'name' => 'ColorizeBot', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 0, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 147, 'name' => 'DeNoise AI', 'category' => 'Photo Editing', 'price' => '$30', 'status' => 'paid', 'likes' => 3, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 148, 'name' => 'Sharpen Pro', 'category' => 'Photo Editing', 'price' => '$30', 'status' => 'paid', 'likes' => 9, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 149, 'name' => 'FocusAI', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 150, 'name' => 'LensBlur AI', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 7, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac')),
        array('id' => 151, 'name' => 'DepthMap AI', 'category' => 'Photo Editing', 'price' => 'Free', 'status' => 'free', 'likes' => 4, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 152, 'name' => 'TextureGen', 'category' => 'Photo Editing', 'price' => '$15/month', 'status' => 'paid', 'likes' => 5, 'description' => 'Powerful AI features', 'platforms' => array('Web', 'Mac', 'Windows')),
        array('id' => 153, 'name' => 'MaterialAI', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'free_plan' => 'Free Plan', 'likes' => 10, 'description' => 'Powerful AI features', 'platforms' => array('Web')),
        array('id' => 154, 'name' => '3DTexture Bot', 'category' => 'Photo Editing', 'price' => '$10/month', 'status' => 'paid', 'likes' => 9, 'description' => 'Powerful AI features', 'platforms' => array('Web'))
    );

    require_once get_template_directory() . '/inc/data-writing-tools.php';
    $writing_tools = tc_get_writing_tools();
    
    // Remove ALL old Writing-category tools from $data so only the 88 from data-writing-tools.php are used
    $non_writing_data = array();
    foreach ($data as $tool) {
        if (isset($tool['category']) && $tool['category'] === 'Writing') {
            continue; // Skip old writing tools entirely
        }
        $non_writing_data[] = $tool;
    }
    
    // Combine: new writing tools + all non-writing tools
    $final_data = array_merge($writing_tools, $non_writing_data);

    // Server-Side sorting
    usort($final_data, function ($a, $b) {
        return $b['likes'] <=> $a['likes'];
    });

    return $final_data;
}
add_filter('toolscodex_ai_tools_data', 'tc_supply_ai_tools_data');

/**
 * Data source for Latest Reviews.
 */
function toolscodex_get_reviews_data()
{
    $reviews = array(
        array('title' => 'CodeCompose Pro', 'category' => 'Coding Assistant', 'score' => 9.8, 'initial' => 'C', 'price' => '$20/mo Pro', 'engine' => 'Multi-Model RAG', 'context' => '2M Tokens', 'slug' => 'codecompose-pro'),
        array('title' => 'VisionDraw v5', 'category' => 'Image Generator', 'score' => 8.5, 'initial' => 'V', 'price' => '$30/mo', 'engine' => 'Diffusion v3', 'context' => '8K Native', 'slug' => 'visiondraw-v5'),
        array('title' => 'MotionShift AI', 'category' => 'Video Editor', 'score' => 7.2, 'initial' => 'M', 'price' => '$25/mo', 'engine' => 'Neural Cut', 'context' => '4K 60fps', 'slug' => 'motionshift-ai'),
        array('title' => 'NeuralCore 8B', 'category' => 'LLM Engine', 'score' => 9.4, 'initial' => 'N', 'price' => 'Free / Open', 'engine' => '8 Billion', 'context' => '128k Tokens', 'slug' => 'neuralcore-8b')
    );
    return apply_filters('toolscodex_reviews_data', $reviews);
}















