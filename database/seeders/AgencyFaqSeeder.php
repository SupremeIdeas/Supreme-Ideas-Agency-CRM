<?php

namespace Database\Seeders;

use App\Models\AgencyFaqCategory;
use App\Models\AgencyFaqItem;
use Illuminate\Database\Seeder;

/**
 * Real content for the public agency site's "Frequently Asked Question" knowledge
 * base (/frequently-asked-question), scraped verbatim from the live
 * www.supremeideas.agency/frequently-asked-question page's own embedded HTML (owner
 * request, 2026-12-13: "please this our general FAQ in supremeideas.agency"). 9
 * topics, 92 real Q&A pairs, same blunt "chaotic good" brand voice as the rest of the
 * site (confirmed against the live page's own source, not re-paraphrased).
 */
class AgencyFaqSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            [
                'slug' => 'website-design',
                'title' => 'Website Design',
                'blurb' => 'building actual growth engines. no, really, I tried just building pretty brochures and it sucked. it’s all about structure now.',
                'sort_order' => 10,
                'items' => [
                    ['q' => 'How long does a typical website project take?', 'a' => 'It varies wildly, but for our "Growth Engine" package, it’s usually 6-8 weeks from our first chat to launch day. Simpler sites are faster (3-4 weeks), but if you need a huge, complex e-commerce platform, it can easily take 10-12 weeks, sometimes longer. Good work takes time, man.'],
                    ['q' => 'What do you need from me to get started?', 'a' => 'Just your time for our initial Deep Dive call. From there, we\'ll need your content (text, images, etc.), but don\'t worry! We have a super simple process, including shared Notion docs, to help you gather it all without getting overwhelmed. If you don\'t have good photos, we can help you source high-quality stock options or recommend a photographer.'],
                    ['q' => 'Will I be able to update the website myself?', 'a' => 'Absolutely! That\'s non-negotiable. We build on easy-to-use platforms (we love WordPress and Webflow) and provide you with personalized training videos so you can confidently manage your own content, like changing hours or posting a blog, without needing a developer for every little thing.'],
                    ['q' => 'Do you provide web hosting?', 'a' => 'We don\'t host websites ourselves, and you shouldn\'t want us to! We believe you should own your own hosting account. It’s safer and gives you total control. But don\'t stress, we\'ll guide you to the best hosting providers for your needs (usually fast, managed platforms) and get everything set up and migrated for you.'],
                    ['q' => 'What if I don’t like the initial design concept?', 'a' => 'No problem! That’s why we call it the Vibe Check. We include a clear feedback and revision process in our agreement. We\'ll work together to tweak the design until it’s something you absolutely love and that actually serves your business goals. We won\'t move to the build-out phase until you say "hell yes!"'],
                    ['q' => 'Seriously, how much does a website really cost?', 'a' => 'As you saw in the table, our "Spark" projects start around a few thousand dollars, with our "Growth Engine" projects being the most common investment. If you\'re looking for a cheap, $500 site, we\'re not the right fit, and honestly, those sites are usually a dumb idea because they\'ll break in six months. We give you a firm, custom quote after our discovery call, once we understand the actual scope.'],
                    ['q' => 'Do you write the copy and provide photos?', 'a' => 'Our main focus is design and development, but we know great copy is essential. If you need help with copywriting or finding great intresting stock photography, we have our amazing content partners (see our Content Creation services!) we can connect you with to make sure the words match the beautiful design.'],
                    ['q' => 'Will my website be mobile-friendly?', 'a' => 'Duh. Is that even still a question in [Current Year]? Every site we build is 100% responsive and looks incredible on all devices. We design the mobile view before the desktop view sometimes, because most of your traffic is probably coming from phones anyway.'],
                    ['q' => 'What about SEO? Do you do that?', 'a' => 'We build a strong SEO foundation into every site (fast speed, clean code, good structure, metadata setup). For ongoing SEO strategy to climb the rankings, like writing all those long-form articles, you\'ll want to check out our Digital Marketing services! That\'s a marathon, not a one-time build.'],
                    ['q' => 'What happens after the 60-day support period ends?', 'a' => 'We hope we\'ve empowered you to handle things yourself! But if you want continued peace of mind, we offer ongoing monthly Care Plans starting at a low retainer to handle all the boring stuff—updates, backups, security monitoring, and minor content tweaks. It\'s like insurance for your digital home.'],
                    ['q' => 'Do you work with clients outside of Nigeria?', 'a' => 'All the time! We’re fully remote, so we can partner with amazing businesses anywhere in the world. Welcome!'],
                    ['q' => 'Why are you guys so... informal?', 'a' => 'Because we’re people! And we’re guessing you are too. We beleive the best work happens when you can be yourself. We’re serious about the quality of our work, but we don’t think you need a suit and tie to build a brilliant website. We just wanna be real with you.'],
                ],
            ],
            [
                'slug' => 'content-creation',
                'title' => 'Content Creation',
                'blurb' => 'we capture your actual voice. yes I know that sounds dramatic—whatever. but it\'s important. we make it sound intresting.',
                'sort_order' => 20,
                'items' => [
                    ['q' => 'How will you capture my authentic voice?', 'a' => 'It starts with our "Voice & Tone" Workshop. We listen deeply, study your past communications, and maintain a constant feedback loop to ensure we always sound like you.'],
                    ['q' => 'Who actually writes the content?', 'a' => 'Our in-house team of professional writers and storytellers, led by our Head of Content. You\'ll work with a dedicated team who knows your brand intimately.'],
                    ['q' => 'What if I don\'t like a piece of content?', 'a' => 'Your honest feedback is crucial! Our process includes rounds of revision, and we will always work with you to refine a piece until you are absolutely proud to share it.'],
                    ['q' => 'How do you come up with ideas for what to write about?', 'a' => 'Through a combination of audience research, keyword analysis, and collaborative brainstorming with you. We find the intersection of what your audience needs and what your brand knows best.'],
                    ['q' => 'Do I need to be a good writer to work with you?', 'a' => 'Not at all! You just need to be an expert in your field. Your job is to provide the knowledge and passion; our job is to shape it into beautiful, effective content.'],
                    ['q' => 'How is content creation different from just hiring a freelance writer?', 'a' => 'We provide a holistic solution: strategy, planning, writing, design, and analysis. It\'s a cohesive team working to build a full content ecosystem, not just isolated articles.'],
                    ['q' => 'How do you measure the success of content?', 'a' => 'We look at a blend of metrics: engagement (comments, shares), audience growth, website traffic, and how content contributes to real business goals like lead generation.'],
                    ['q' => 'Do you handle the design part of the content too?', 'a' => 'Yes. For things like blog posts, social media graphics, and downloadable guides, our designers work alongside our writers to create a beautiful final product.'],
                    ['q' => 'Can you repurpose old content I already have?', 'a' => 'Absolutely! We love finding hidden gems in your archives. We can often refresh, expand, or repurpose old content into new formats to give it a second life.'],
                    ['q' => 'How much content do I really need?', 'a' => 'It\'s about quality and consistency, not just quantity. We\'ll work with you to find a sustainable rhythm that serves your audience without overwhelming your resources.'],
                    ['q' => 'Is your content SEO-friendly?', 'a' => 'Yes. We weave SEO best practices into our content creation process naturally, focusing on user intent and valuable information, which is what search engines love most.'],
                ],
            ],
            [
                'slug' => 'authentic-branding',
                'title' => 'Authentic Branding',
                'blurb' => 'figuring out your core vibe. a brand is the gut feeling people have. at first I thought it’d be easy. Lol. Nope. let\'s get into it.',
                'sort_order' => 30,
                'items' => [
                    ['q' => 'What exactly is a brand?', 'a' => 'A brand is the gut feeling a person has about your business. It\'s your reputation. Our job is to intentionally shape that feeling through strategy, messaging, and design.'],
                    ['q' => 'Why is branding so important?', 'a' => 'It builds trust, creates recognition, inspires loyalty, and allows you to command a premium. It\'s the difference between a one-time transaction and a lifelong relationship.'],
                    ['q' => 'How long does the branding process take?', 'a' => 'For our comprehensive "Blossom" package, the journey typically takes 8-12 weeks. This gives us the necessary time for deep thought, creative exploration, and collaboration.'],
                    ['q' => 'What\'s the ROI on professional branding?', 'a' => 'While it can be hard to track like an ad click, the ROI is immense: increased customer loyalty, higher perceived value (allowing for better pricing), easier marketing, and attracting top talent. It\'s a long-term investment that pays dividends across your entire business.'],
                    ['q' => 'How involved will I need to be in the process?', 'a' => 'We need your passion and expertise! We\'ll need you most during the initial discovery sessions and at key feedback stages. We handle the heavy lifting, but your insight is the magic ingredient.'],
                    ['q' => 'Do I really need a full strategy, or can I just get a logo?', 'a' => 'We believe a logo without a strategy is just a picture. The strategy is what gives the logo meaning and power. We exclusively offer integrated strategy and design to ensure your brand is built to last.'],
                    ['q' => 'What if I don\'t know what my brand\'s story is?', 'a' => 'That\'s why we\'re here! It\'s our specialty to help you uncover and articulate the story that\'s already there. You don\'t have to have it all figured out before you come to us.'],
                    ['q' => 'What do the final Brand Guidelines include?', 'a' => 'It\'s a comprehensive PDF that details your brand strategy, logo usage rules, color codes, typography system, tone of voice, and examples of your brand in action. It\'s your guide to brand consistency.'],
                    ['q' => 'Can you help us with our website and marketing after the branding is done?', 'a' => 'Yes! That\'s the beauty of our agency. Your new brand becomes the perfect foundation for the work we can do together on your new website and digital marketing campaigns.'],
                    ['q' => 'How is Supreme Ideas different from a freelance designer?', 'a' => 'We bring the power of a collaborative team—a strategist, designer, and copywriter—to your project. This ensures your brand is strong and cohesive from every angle.'],
                    ['q' => 'What if our team has different opinions on the design?', 'a' => 'This is common! Our process is designed to build consensus. By grounding every design decision in the brand strategy we all agreed on, we can navigate feedback objectively and find a solution that best serves the brand\'s goals.'],
                    ['q' => 'What does this investment typically look like?', 'a' => 'Our foundational "Seed" packages begin in the low thousands, with our comprehensive "Blossom" package being the most common and significant investment in a business\'s future. We provide a custom proposal after we understand your unique needs.'],
                ],
            ],
            [
                'slug' => 'video-creation',
                'title' => 'Video Creation',
                'blurb' => 'animation that actually converts. 2D, 3D... whatever you need to get the point across.',
                'sort_order' => 40,
                'items' => [
                    ['q' => 'What types of animated videos do you create?', 'a' => 'We create high-impact 2D and 3D animated videos including brand awareness ads, product showcases, explainer videos, social media ads, character animations, motion graphics, and website hero videos. Every project is tailored to your specific campaign objective.'],
                    ['q' => 'What is the difference between 2D and 3D animation?', 'a' => '2D animation is flat and stylized, making it perfect for storytelling, explainers, and character-driven ads. 3D animation adds depth and realism, which works especially well for product demonstrations, architectural visuals, and premium brand presentations. We help you choose the right format based on your goals and audience.'],
                    ['q' => 'How does your video production process work?', 'a' => 'Our process includes discovery, strategy alignment, scriptwriting, storyboard development, visual design, animation, sound design, voiceover integration, and final delivery. You are involved at key approval stages to ensure everything aligns with your vision.'],
                    ['q' => 'Do you provide scriptwriting and voiceover services?', 'a' => 'Yes. We handle scriptwriting to ensure your message is clear, persuasive, and aligned with your brand voice. We also provide professional voiceover options in different tones and accents depending on your target market.'],
                    ['q' => 'How long does it take to complete an animated video?', 'a' => 'Production timelines vary depending on complexity. A short 2D animation may take a few weeks, while detailed 3D projects with custom modeling and advanced scenes may take longer. We provide a clear timeline before the project begins.'],
                    ['q' => 'What information do you need from us to get started?', 'a' => 'We typically require your brand assets such as logo, colors, fonts, target audience details, campaign goals, and any key messages you want included. If you are unsure, we guide you through a simple onboarding process.'],
                    ['q' => 'How many revisions are included?', 'a' => 'We include structured revision rounds during the script, storyboard, and animation stages. This ensures your feedback is properly incorporated while keeping the project efficient and on schedule.'],
                    ['q' => 'Can you create videos optimized for social media and ads?', 'a' => 'Yes. We deliver multiple aspect ratios and formats optimized for platforms like Instagram, Facebook, YouTube, LinkedIn, TikTok, and website placements. Each version is structured to perform well within its specific platform.'],
                    ['q' => 'How much does a 2D or 3D animated video cost?', 'a' => 'Pricing depends on video length, animation complexity, custom illustrations, 3D modeling requirements, voiceovers, and overall production scope. After understanding your goals, we provide a transparent proposal tailored to your project.'],
                    ['q' => 'Will the video match our brand identity?', 'a' => 'Absolutely. Every video is designed around your brand identity including colors, typography, tone, and messaging. The goal is to create something that feels fully aligned with your business and recognizable to your audience.'],
                    ['q' => 'Can animated videos really increase sales?', 'a' => 'Yes. When executed strategically, animated videos improve message clarity, increase engagement, strengthen brand recall, and drive stronger call-to-action responses. The combination of visual storytelling and persuasive scripting makes them powerful conversion tools.'],
                    ['q' => 'Do you offer ongoing video content support?', 'a' => 'Yes. If you need recurring ad creatives, seasonal campaigns, product launches, or continuous brand storytelling, we can structure a long-term video production partnership.'],
                ],
            ],
            [
                'slug' => 'digital-marketing',
                'title' => 'Digital Marketing',
                'blurb' => 'ads, SEO, all the tech stuff. it\'s messy, but we love getting into the weeds. let some thoughts run wild here.',
                'sort_order' => 50,
                'items' => [
                    ['q' => 'How long until I see results?', 'a' => 'For paid ads, you\'ll see data and results in the first month—it’s immediate data, but usually negative until we dial in the targeting. For SEO and organic content, it\'s a slow burn. We usually see significant traction on organic growth after 4-6 months, honestly. We can\'t cheat Google, and anyone who promises instant SEO is trying to pull a fast one. We need time to build trust with the algorithm.'],
                    ['q' => 'What advertising budget do you recommend?', 'a' => 'It totally depends on your industry and goals. But here\'s the rule: we start small ($500-$1000 a month minimum to get meaningful data), gather data, and only scale the budget when the campaign is proven profitable (positive ROAS/CPA). We won\'t just burn your cash on a hunch, that\'s a dumb idea for a business relationship. The budget is totally separate from our management fee, by the way.'],
                    ['q' => 'What platforms do you work with and how do you handle the tech?', 'a' => 'Everything, man. We integrate and manage Google Ads, Meta (Facebook/Instagram), LinkedIn, TikTok, and then the CRM/Email side: Klaviyo, HubSpot, Mailchimp, custom CRMs—you name it. If it converts, we can manage it. The tech setup is messy, and we\'re not afraid to get into the weeds of your Google Tag Manager or CRM API to make sure the data flows right, because if the data is broken, your funnels are broken.'],
                    ['q' => 'How often do we communicate?', 'a' => 'We set up weekly or bi-weekly check-ins depending on your package, plus we\'re always available via Slack for urgent stuff. You’ll get a consistent report on the KPIs that matter (like CPA and CLV), not just vanity metrics.'],
                    ['q' => 'How do you handle A/B testing?', 'a' => 'It\'s continuous and brutal. We test everything: headlines, buttons, images, offers, audiences, and even landing page layouts. We have a testing budget built into our process because testing is the only way to get smarter. We run tests until we find a clear winner, and then we immediately try to beat that winner. It never stops, no, really, you can\'t stop testing.'],
                    ['q' => 'Can you work with my existing in-house team?', 'a' => 'Absolutely. We\'re great collaborators. We can handle the tactical execution (like ad optimization and email deployment) while your team focuses on product development or sales. We\'re here to fill the gaps, not replace people. We use shared Trello or Notion boards for handoffs, and we respect that your internal team has valuable context we don\'t. We\'re here to make them look good, too.'],
                    ['q' => 'How is this different from just hiring a marketing freelancer?', 'a' => 'A freelancer is one person handling one channel (e.g., just Facebook Ads). We are an entire, interconnected system. We cover strategy, content alignment, CRO, email, and reporting—all designed to work together to build a functional engine, not just a series of isolated, random tasks.'],
                ],
            ],
            [
                'slug' => 'business-planning',
                'title' => 'Business Planning',
                'blurb' => 'mapping out the future. it looked easy but turns out... not so much. you need a compass.',
                'sort_order' => 60,
                'items' => [
                    ['q' => 'Is a business plan only for getting a bank loan or investors?', 'a' => 'Not at all. While it\'s essential for that, its most important job is to serve as an internal compass for you and your team, keeping everyone aligned, focused, and motivated.'],
                    ['q' => 'I\'m not a "numbers person." Is the financial part hard?', 'a' => 'It can feel intimidating, but we make it human. We walk you through it step-by-step, helping you understand the story the numbers tell. You bring the knowledge of your business; we\'ll help with the spreadsheets.'],
                    ['q' => 'What if my plans change after we finish the document?', 'a' => 'They will! A good plan is not a rigid cage; it\'s a flexible map. It provides a direction, but you can always choose a different path. Our "Quarterly Compass" session is designed specifically to help with this.'],
                    ['q' => 'How is this different from working with a business coach?', 'a' => 'A coach is an excellent partner for personal development and accountability. Our focus is on co-creating a tangible, strategic asset—the plan itself. We architect the "what" and the "how" so that you (and your coach) can better focus on the "who."'],
                    ['q' => 'How long does the business planning process take?', 'a' => 'For our comprehensive "Atlas" package, the journey is typically 6-8 weeks. This allows for deep thinking, research, and collaboration without losing momentum.'],
                    ['q' => 'What do you need from me to start?', 'a' => 'Your passion, your expertise, and your willingness to dream and think deeply. We\'ll guide you through the rest.'],
                    ['q' => 'I\'m just starting out. Is it too early for a business plan?', 'a' => 'It\'s never too early for clarity. Even a simple, foundational plan can save you immense time and money by ensuring you start on the right path.'],
                    ['q' => 'Will you write the entire plan for me?', 'a' => 'No, and you wouldn\'t want us to. This is a collaborative process. We write it with you. You are the visionary; we are the architects and scribes. It\'s your plan, infused with your heart.'],
                    ['q' => 'What does the final business plan look like?', 'a' => 'It\'s a beautifully designed, professionally written document (in PDF format) that tells your story in a clear, compelling, and powerful way.'],
                    ['q' => 'How do you determine the financial projections?', 'a' => 'We use a combination of your industry knowledge, our market research, and established financial modeling principles to create projections that are both ambitious and grounded in reality.'],
                    ['q' => 'Does the plan include a marketing strategy?', 'a' => 'Yes. A core component of the plan is a clear roadmap outlining how you will reach and connect with your ideal customers.'],
                    ['q' => 'Why should I invest in this instead of just figuring it out as I go?', 'a' => 'Because clarity is priceless. A solid plan can prevent costly mistakes, accelerate your growth, and give you the confidence that comes from knowing you are building on a solid foundation. It\'s an investment in peace of mind.'],
                ],
            ],
            [
                'slug' => 'social-media',
                'title' => 'Social Media Management',
                'blurb' => 'building a real community. not just chasing likes, because that\'s a dumb idea.',
                'sort_order' => 70,
                'items' => [
                    ['q' => 'Do I need to be on TikTok/Instagram/LinkedIn?', 'a' => 'Absolutely not. You need to be where your people are. We\'ll help you figure out where that is and focus our energy there. Being amazing on one platform is better than being mediocre on five.'],
                    ['q' => 'How long does it take to see results?', 'a' => 'If "results" mean more followers, that can happen quickly. If "results" mean building a real, engaged community that trusts you... that takes time. It\'s like building a real-life friendship. Expect to see real momentum in 4-6 months of consistent, soulful work.'],
                    ['q' => 'What\'s the ROI of community building?', 'a' => 'The ROI is trust. It\'s having a built-in focus group that loves you, a group of customers who will forgive you when you mess up, and a legion of fans who will sell your product for you through word-of-mouth. It\'s the most valuable, long-term marketing asset you can build.'],
                    ['q' => 'What if we get negative comments?', 'a' => 'We will welcome them. A negative comment isn\'t a crisis; it\'s an opportunity. It\'s a chance to listen, to show you care, and to solve a problem publicly. We\'ll handle them with empathy and grace.'],
                    ['q' => 'How much will I need to be involved?', 'a' => 'We\'ll need your insight, especially at the start. We\'ll have an initial strategy session and a monthly check-in. But our goal is to take the day-to-day work completely off your plate so you can focus on your business.'],
                    ['q' => 'Do you create the photos and videos?', 'a' => 'Our service focuses on the strategy, the copywriting, and the community management. We can create beautiful graphics from your existing assets. For new photography or video production, we\'d bring in our talented Video Creation team as a separate project.'],
                    ['q' => 'Will you be answering DMs?', 'a' => 'Yes. This is crucial. We\'ll work with you to create a guide for what we can answer directly and when we need to loop you in.'],
                    ['q' => 'Is it better to have 100,000 followers or 1,000 true fans?', 'a' => '1,000 true fans. Every single time. We\'d rather have a small room full of people who are leaning in than a stadium full of people who are on their phones.'],
                    ['q' => 'Can you just run ads for us to grow faster?', 'a' => 'We can, and our Digital Marketing service integrates perfectly with this. But we believe it\'s best to first build a warm, inviting living room before you start sending out paid invitations to the party.'],
                    ['q' => 'How will you know what to post?', 'a' => 'Through the deep work we do in our strategy phase. We\'ll define your content pillars and your brand voice, and create a content calendar. We don\'t guess.'],
                    ['q' => 'What if our industry is "boring"?', 'a' => 'No industry is boring if you focus on the people in it. Every industry has challenges, successes, and stories. We\'ll find them.'],
                    ['q' => 'What does our partnership actually look like?', 'a' => 'It looks like a shared Slack channel for quick chats, a monthly strategy call, a clear content calendar, and a team that feels like an extension of your own. It feels like you finally have people who care about your community as much as you do.'],
                ],
            ],
            [
                'slug' => 'ai-integration',
                'title' => 'Ai Integration',
                'blurb' => 'custom agents, not just a £50 plugin. it saves so much time.',
                'sort_order' => 80,
                'items' => [
                    ['q' => 'What\'s the real difference between this and just using a ChatGPT Plus account?', 'a' => 'Everything. ChatGPT is a phenomenal general-purpose tool. We build specialists. Our agents are trained only on your data, integrated directly into your workflows, and designed with a specific business purpose and personality. It\'s the difference between hiring a smart intern and hiring a seasoned executive with 20 years of experience in your exact field.'],
                    ['q' => 'Why are you so expensive compared to a £50/month chatbot plugin?', 'a' => 'Because we are not a plugin. We are a strategic partner. You\'re not paying for a piece of software; you\'re investing in a bespoke system designed to solve major business problems. You\'re paying for the strategy, the custom integration, the personality design, and the ongoing optimization that creates a massive ROI by saving hundreds of human hours and dramatically improving efficiency. It\'s like asking why a custom-tailored suit costs more than one off the rack.'],
                    ['q' => 'How do you handle data privacy and security? This is huge for us.', 'a' => 'It\'s huge for us, too. We take a security-first approach. We build on enterprise-grade infrastructure (like OpenAI\'s enterprise APIs, Google Cloud, AWS, etc.). Your proprietary data is never used to train public models. We adhere to strict data handling protocols and can build within your own cloud environment for maximum security if required. We\'ll sign any NDA you throw at us.'],
                    ['q' => 'Do we own the AI agent you build?', 'a' => 'Yes. 100%. The final code, the agent persona, the workflows—it\'s all your intellectual property. We\'re the architects and builders, but you own the building.'],
                    ['q' => 'What systems can you actually integrate with?', 'a' => 'It\'s probably easier to list what we can\'t integrate with. If it has an API, we can connect to it. Slack, Microsoft Teams, Salesforce, HubSpot, Zendesk, Intercom, Asana, Trello, Google Workspace, your custom-built internal database... you name it, we\'ll make your agent talk to it.'],
                    ['q' => 'What if we just want the simple "Spark" chatbot to start?', 'a' => 'That\'s a great place to start. It\'s a low-risk way to see our philosophy in action. We\'ll build you the best damn FAQ chatbot you\'ve ever seen, and when you\'re ready to automate more complex parts of your business, we\'ll be here.'],
                    ['q' => 'How long until we see a return on our investment?', 'a' => 'It depends on the process we\'re automating, but most of our clients see a tangible ROI within the first 3-4 months. When you calculate the cost of the human hours saved on a repetitive task, the impact becomes very clear, very quickly. We\'ll even help you build the business case to prove it.'],
                    ['q' => 'How long does the integration process take?', 'a' => 'For a Catalyst (single bottleneck) agent, the first working version is usually ready within 4 weeks. For the larger Symbiote and Singularity projects, the first high-impact module is ready within 6-8 weeks, and then we move into the monthly optimization rhythm.'],
                ],
            ],
            [
                'slug' => 'on-demand',
                'title' => 'Supreme Ideas On Demand',
                'blurb' => 'our subscription model. it\'s literally just our team doing the work for you.',
                'sort_order' => 90,
                'items' => [
                    ['q' => 'What exactly is \'capacity\'? How much work can I actually get done in a month?', 'a' => 'Capacity is kinda like how much work we can actually handle without sacrificing quality. It\'s not about \'hours\' because that\'s a dumb idea—some design tasks take 20 mins, some code takes 5 hours. We manage a running queue. The higher your tier, the more high-complexity projects we can run concurrently and the quicker we move through the queue. Think \'Core\' is great for maintenance and small assets. \'Growth\' can handle a dedicated landing page build and content. It’s all about getting the right things done, beautifully, not just burning a clock.'],
                    ['q' => 'What is your typical turnaround time?', 'a' => 'For quick-fire tasks (like a social graphic or a website text tweak), usually 48 hours or less. For big stuff—a new landing page, a pillar article, a technical SEO audit—it depends on the scope, obviously. We always give you a clear deadline on the project board before we start, and we rarely miss those. If you\'re on the \'Scale\' plan, you get the highest priority, so things move faster across the board.'],
                    ['q' => 'Can I pause or cancel my subscription?', 'a' => 'Yep. This isn\'t a 12-month contract. We\'re month-to-month. If your budget tightens up or you\'re heading into a quiet season, you can pause your partnership and restart when you need us again. We just ask for 14 days notice so we can wrap up any active projects beautifully and not just drop them in the middle of a thought.'],
                    ['q' => 'Who are the people actually doing the work? Are they random freelancers?', 'a' => 'They\'re our team! We don\'t use platforms to find random freelancers for your stuff—no, really, I tried this and it sucked. Every designer, developer, and writer is an in-house specialist dedicated to Supreme Ideas. They\'re all masters of their craft who genuinely love this stuff. The best part? They get to know your brand intimately, so you stop having to onboard new people every three weeks. It’s the opposite of outsourcing.'],
                    ['q' => 'What if I need unlimited revisions?', 'a' => 'If you hate it, we fix it. Simple. We don\'t put a hard cap on revisions because that\'s just corporate bullshit. However, we\'re not running in circles. We aim for perfection on the first or second round. The key is the briefing process—if we nail that upfront, revisions are minimal. We keep working until you\'re genuinely happy, provided the feedback stays within the original scope. If you change the entire vision halfway through? That counts as a new request, obviously.'],
                    ['q' => 'What happens if I don\'t use up all my capacity this month?', 'a' => 'This is a retainer for our availability, so you\'re securing a dedicated slice of our team\'s time. We don\'t \'roll over\' capacity into the next month, as that would just break our scheduling system (and cause a huge backlog—a dumb idea). BUT, if we see your queue is light, we are proactive. We\'ll suggest high-value, easy-win tasks, like minor conversion rate optimisations or technical cleanups. We want you to get full value, always.'],
                ],
            ],
        ];

        foreach ($topics as $topic) {
            $category = AgencyFaqCategory::updateOrCreate(
                ['slug' => $topic['slug']],
                [
                    'title' => $topic['title'],
                    'blurb' => $topic['blurb'],
                    'sort_order' => $topic['sort_order'],
                    'published' => true,
                ]
            );

            foreach ($topic['items'] as $i => $item) {
                AgencyFaqItem::updateOrCreate(
                    ['agency_faq_category_id' => $category->id, 'question' => $item['q']],
                    [
                        'answer' => $item['a'],
                        'sort_order' => ($i + 1) * 10,
                        'published' => true,
                    ]
                );
            }
        }
    }
}
