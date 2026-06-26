<?php
/**
 * Data file for AI Guides & Articles.
 *
 * Extracted from functions.php to reduce code bloat.
 * 
 * @package toolscodex
 */

/**
 * Data source for Category-based Guides.
 */
function toolscodex_get_guides_categories()
{
    $categories = array(
        array(
            'name' => 'Prompt Engineering & LLM Mastery',
            'slug' => 'prompt-engineering',
            'desc' => 'Master the art of crafting optimal prompts and understanding large language model architectures for maximum output quality.',
            'accent' => '#4f46e5',
            'accent_light' => 'rgba(37, 99, 235,0.08)',
            'icon' => 'fa-terminal',
            'articles' => array(
                array('title' => 'The Complete System Prompt Architecture Guide', 'excerpt' => 'Build robust system prompts that enforce strict JSON outputs, persona consistency, and error-resilient conversation flows across GPT-4 and Claude 3.', 'time' => '35 min', 'level' => 'Advanced', 'thumb_color' => '#4f46e5', 'slug' => 'system-prompt-architecture'),
                array('title' => 'Chain-of-Thought Prompting for Complex Reasoning', 'excerpt' => 'Implement step-by-step reasoning chains that dramatically improve accuracy on multi-step math, logic, and code debugging tasks.', 'time' => '25 min', 'level' => 'Intermediate', 'thumb_color' => '#6366f1', 'slug' => 'chain-of-thought-prompting'),
                array('title' => 'Few-Shot vs Zero-Shot: When to Use Each Strategy', 'excerpt' => 'Data-backed analysis of when providing examples improves output quality versus relying on instruction-only prompts.', 'time' => '20 min', 'level' => 'Beginner', 'thumb_color' => '#818cf8', 'slug' => 'few-shot-vs-zero-shot'),
                array('title' => 'Building Multi-Agent Prompt Pipelines', 'excerpt' => 'Orchestrate multiple LLM calls into coordinated pipelines for research, writing, editing, and fact-checking workflows.', 'time' => '45 min', 'level' => 'Expert', 'thumb_color' => '#2563eb', 'slug' => 'multi-agent-prompt-pipelines'),
                array('title' => 'Token Optimization: Reducing Costs Without Losing Quality', 'excerpt' => 'Proven techniques to compress prompts, batch intelligently, and choose the right model tier for each task type.', 'time' => '18 min', 'level' => 'Intermediate', 'thumb_color' => '#4f46e5', 'slug' => 'token-optimization-costs'),
                array('title' => 'RAG Implementation: From Zero to Production', 'excerpt' => 'End-to-end guide for building retrieval-augmented generation systems with vector databases, chunking strategies, and ranking optimizations.', 'time' => '50 min', 'level' => 'Advanced', 'thumb_color' => '#3730a3', 'slug' => 'rag-implementation-guide'),
            )
        ),
        array(
            'name' => 'AI Image & Video Generation',
            'slug' => 'image-video',
            'desc' => 'Create stunning visuals and video content using the latest diffusion models, from Midjourney to Runway and Sora.',
            'accent' => '#ffffff',
            'accent_light' => 'rgba(37, 99, 235,0.08)',
            'icon' => 'fa-palette',
            'articles' => array(
                array('title' => 'Mastering Midjourney v6: Complete Parameter Handbook', 'excerpt' => 'Every parameter, style reference, and character consistency technique explained with real-world comparison shots.', 'time' => '40 min', 'level' => 'Intermediate', 'thumb_color' => '#ffffff', 'slug' => 'midjourney-v6-handbook'),
                array('title' => 'ComfyUI Workflows for Frame-Consistent Video', 'excerpt' => 'Build custom nodes, chain ControlNets, and utilize AnimateDiff for production-quality animated sequences.', 'time' => '55 min', 'level' => 'Advanced', 'thumb_color' => '#f472b6', 'slug' => 'comfyui-video-workflows'),
                array('title' => 'Stable Diffusion XL: Local Setup & Fine-Tuning', 'excerpt' => 'Step-by-step installation, LoRA training, and checkpoint merging for creating custom visual styles on your hardware.', 'time' => '60 min', 'level' => 'Expert', 'thumb_color' => '#db2777', 'slug' => 'sdxl-local-setup'),
                array('title' => 'AI Upscaling Compared: Real-ESRGAN vs Topaz vs Magnific', 'excerpt' => 'Side-by-side benchmarks of resolution enhancement tools measuring detail preservation, artifact reduction, and speed.', 'time' => '22 min', 'level' => 'Beginner', 'thumb_color' => '#ffffff', 'slug' => 'ai-upscaling-compared'),
                array('title' => 'DALL-E 3 vs Midjourney v6: Head-to-Head Creative Showdown', 'excerpt' => 'Rigorous comparison across 12 creative categories including typography, photorealism, composition, and concept art.', 'time' => '30 min', 'level' => 'Beginner', 'thumb_color' => '#f9a8d4', 'slug' => 'dalle3-vs-midjourney'),
                array('title' => 'Video AI: Runway Gen-3 vs Pika vs Sora Deep Dive', 'excerpt' => 'Comprehensive evaluation of text-to-video quality, motion coherence, camera control, and practical use cases.', 'time' => '35 min', 'level' => 'Intermediate', 'thumb_color' => '#1d4ed8', 'slug' => 'video-ai-deep-dive'),
            )
        ),
        array(
            'name' => 'AI Coding & Development',
            'slug' => 'coding-dev',
            'desc' => 'Accelerate your development workflow with AI-powered coding assistants, automated debugging, and intelligent code generation.',
            'accent' => '#06b6d4',
            'accent_light' => 'rgba(6,182,212,0.08)',
            'icon' => 'fa-code',
            'articles' => array(
                array('title' => 'GitHub Copilot vs Cursor vs Cody: IDE Shootout 2025', 'excerpt' => 'In-depth comparison of code completion accuracy, context awareness, codebase indexing, and real-world productivity gains.', 'time' => '38 min', 'level' => 'Intermediate', 'thumb_color' => '#06b6d4', 'slug' => 'copilot-cursor-cody-shootout'),
                array('title' => 'Building Full-Stack Apps with Claude Code', 'excerpt' => 'From scaffold to deployment: implementing a complete Next.js application using agentic AI coding with terminal access.', 'time' => '65 min', 'level' => 'Advanced', 'thumb_color' => '#22d3ee', 'slug' => 'fullstack-claude-code'),
                array('title' => 'Automated Testing with AI: Coverage Without the Grind', 'excerpt' => 'Generate unit, integration, and E2E tests using LLMs with strategies for maintaining test quality over time.', 'time' => '28 min', 'level' => 'Intermediate', 'thumb_color' => '#0891b2', 'slug' => 'automated-testing-ai'),
                array('title' => 'AI-Powered Code Review: Best Practices and Pitfalls', 'excerpt' => 'How to integrate AI reviewers into your PR workflow without creating blind spots in security or logic.', 'time' => '20 min', 'level' => 'Beginner', 'thumb_color' => '#06b6d4', 'slug' => 'ai-code-review'),
                array('title' => 'Local AI Models for Coding: Ollama + Continue Setup', 'excerpt' => 'Run DeepSeek, CodeGemma, and StarCoder locally for private, offline coding assistance with zero cloud dependency.', 'time' => '45 min', 'level' => 'Advanced', 'thumb_color' => '#155e75', 'slug' => 'local-ai-models-coding'),
                array('title' => 'Debugging with AI: From Stack Trace to Fix in Seconds', 'excerpt' => 'Techniques for feeding error context to LLMs effectively, including log streaming, reproduction steps, and scope narrowing.', 'time' => '22 min', 'level' => 'Beginner', 'thumb_color' => '#0e7490', 'slug' => 'debugging-with-ai'),
            )
        ),
        array(
            'name' => 'AI for Business & Marketing',
            'slug' => 'business-marketing',
            'desc' => 'Leverage artificial intelligence for content marketing, sales automation, customer insights, and strategic business growth.',
            'accent' => '#f59e0b',
            'accent_light' => 'rgba(245,158,11,0.08)',
            'icon' => 'fa-chart-line',
            'articles' => array(
                array('title' => 'AI Content Pipeline: From Ideation to Published Article', 'excerpt' => 'Build a repeatable content production system using AI for research, outlining, drafting, SEO optimization, and editing.', 'time' => '32 min', 'level' => 'Intermediate', 'thumb_color' => '#f59e0b', 'slug' => 'ai-content-pipeline'),
                array('title' => 'Jasper vs Copy.ai vs Writesonic: Marketing AI Compared', 'excerpt' => 'Feature-by-feature analysis of leading marketing AI tools across ad copy, blog content, and email campaigns.', 'time' => '25 min', 'level' => 'Beginner', 'thumb_color' => '#fbbf24', 'slug' => 'jasper-copyai-writesonic'),
                array('title' => 'AI-Powered SEO: Keyword Research & Content Optimization', 'excerpt' => 'Use AI to discover low-competition keywords, create semantically rich content clusters, and optimize for featured snippets.', 'time' => '40 min', 'level' => 'Advanced', 'thumb_color' => '#d97706', 'slug' => 'ai-powered-seo'),
                array('title' => 'Building AI Chatbots for Customer Support', 'excerpt' => 'Deploy intelligent chatbots using GPT-4 fine-tuning, knowledge bases, and escalation logic for real-world customer service.', 'time' => '50 min', 'level' => 'Advanced', 'thumb_color' => '#f59e0b', 'slug' => 'ai-chatbots-support'),
                array('title' => 'AI Email Marketing: Personalization at Scale', 'excerpt' => 'Generate personalized subject lines, body copy, and send-time optimization using AI-powered email marketing stacks.', 'time' => '18 min', 'level' => 'Beginner', 'thumb_color' => '#fcd34d', 'slug' => 'ai-email-marketing'),
                array('title' => 'Social Media Automation with AI Tools', 'excerpt' => 'Automate content scheduling, caption generation, hashtag research, and engagement analytics across all major platforms.', 'time' => '24 min', 'level' => 'Intermediate', 'thumb_color' => '#b45309', 'slug' => 'social-media-ai-automation'),
            )
        ),
        array(
            'name' => 'AI Audio & Music Production',
            'slug' => 'audio-music',
            'desc' => 'Explore AI-powered music generation, text-to-speech, voice cloning, and professional audio production workflows.',
            'accent' => '#8b5cf6',
            'accent_light' => 'rgba(37, 99, 235,0.08)',
            'icon' => 'fa-headphones',
            'articles' => array(
                array('title' => 'Suno vs Udio: AI Music Generation Head-to-Head', 'excerpt' => 'Compare composition quality, vocal realism, genre versatility, and licensing terms between the two leading AI music platforms.', 'time' => '28 min', 'level' => 'Beginner', 'thumb_color' => '#8b5cf6', 'slug' => 'suno-vs-udio'),
                array('title' => 'ElevenLabs Voice Cloning: Complete Professional Guide', 'excerpt' => 'Create hyper-realistic voice clones for podcasts, audiobooks, and video narration with proper consent and quality optimization.', 'time' => '35 min', 'level' => 'Intermediate', 'thumb_color' => '#60a5fa', 'slug' => 'elevenlabs-voice-cloning'),
                array('title' => 'AI Podcast Production: Record, Edit & Distribute', 'excerpt' => 'End-to-end podcast workflow using Descript, ElevenLabs, and AI editing tools for professional-grade audio content.', 'time' => '40 min', 'level' => 'Intermediate', 'thumb_color' => '#7c3aed', 'slug' => 'ai-podcast-production'),
                array('title' => 'Text-to-Speech Showdown: 6 Platforms Compared', 'excerpt' => 'Blind-test evaluations of Murf, Play.ht, ElevenLabs, Amazon Polly, Google TTS, and Azure Speech across naturalness and latency.', 'time' => '22 min', 'level' => 'Beginner', 'thumb_color' => '#8b5cf6', 'slug' => 'tts-platforms-compared'),
                array('title' => 'AI Audio Restoration & Noise Removal Techniques', 'excerpt' => 'Rescue poor-quality recordings using AI-powered spectral editing, background noise isolation, and dynamic enhancement.', 'time' => '18 min', 'level' => 'Beginner', 'thumb_color' => '#6d28d9', 'slug' => 'ai-audio-restoration'),
                array('title' => 'Soundtrack Composition with AI: Film & Video Scoring', 'excerpt' => 'Generate custom soundtracks matching mood, tempo, and scene transitions using AI composition tools for video producers.', 'time' => '30 min', 'level' => 'Advanced', 'thumb_color' => '#5b21b6', 'slug' => 'ai-soundtrack-composition'),
            )
        ),
        array(
            'name' => 'AI Automation & Workflows',
            'slug' => 'automation',
            'desc' => 'Build intelligent automations, agent pipelines, and no-code AI workflows that save hundreds of hours each month.',
            'accent' => '#10b981',
            'accent_light' => 'rgba(16,185,129,0.08)',
            'icon' => 'fa-robot',
            'articles' => array(
                array('title' => 'Zapier AI + Make.com: Automation Platform Comparison', 'excerpt' => 'Feature and pricing comparison of leading automation platforms with AI-specific capabilities, triggers, and integrations.', 'time' => '30 min', 'level' => 'Beginner', 'thumb_color' => '#10b981', 'slug' => 'zapier-vs-make'),
                array('title' => 'Building Custom AI Agents with LangChain', 'excerpt' => 'Implement autonomous agents that can reason, use tools, access databases, and complete multi-step tasks independently.', 'time' => '55 min', 'level' => 'Expert', 'thumb_color' => '#34d399', 'slug' => 'langchain-ai-agents'),
                array('title' => 'Notion AI Workflows for Team Productivity', 'excerpt' => 'Design intelligent workspace templates with AI-powered summarization, task extraction, and knowledge base management.', 'time' => '22 min', 'level' => 'Beginner', 'thumb_color' => '#059669', 'slug' => 'notion-ai-workflows'),
                array('title' => 'No-Code AI App Building: Bubble + OpenAI Integration', 'excerpt' => 'Build and deploy AI-powered web applications without writing code using Bubble and OpenAI API integration plugins.', 'time' => '45 min', 'level' => 'Intermediate', 'thumb_color' => '#10b981', 'slug' => 'nocode-ai-bubble'),
                array('title' => 'AI Data Analysis: From Spreadsheets to Insights', 'excerpt' => 'Use AI tools to analyze datasets, generate visualizations, identify trends, and create automated reporting dashboards.', 'time' => '28 min', 'level' => 'Intermediate', 'thumb_color' => '#6ee7b7', 'slug' => 'ai-data-analysis'),
                array('title' => 'Enterprise AI Deployment: Security, Compliance & Scale', 'excerpt' => 'Navigate data privacy regulations, implement access controls, and scale AI systems for enterprise environments safely.', 'time' => '38 min', 'level' => 'Advanced', 'thumb_color' => '#047857', 'slug' => 'enterprise-ai-deployment'),
            )
        ),
    );
    return apply_filters('toolscodex_guides_categories', $categories);
}




