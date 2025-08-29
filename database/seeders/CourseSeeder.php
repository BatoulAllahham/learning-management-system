<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $course = Course::create([
            'teacher_id' => 2,
            'category_id' => 1,
            'title' => 'PHP for Beginners',
            'requirements_to_start' => 'Basic knowledge of basic programming ,HTML and Css.',
            'description' => 'A practical course that introduces you to the fundamentals of PHP programming.',
            'is_free' => false,
            'price' => 49.99,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751071735/Screenshot_167_sv4tba.png',
        ]);

        $lessons = [
            [
                'title' => 'Introduction to PHP',
                'description' => 'Learn what PHP is, where it is used, and how to set up your environment.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750876641/Learn_PHP_8_In_Arabic_2022_-__001_-_Introduction_And_Important_Information_720P_HD_x2oz4k.mp4',
                'video_duration' => 448,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751071743/Screenshot_166_rztz0w.png',
                'is_free' => true,
            ],
            [
                'title' => 'Whats new and how you study the course',
                'description' => 'Whats new and how you study the course.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750875210/Learn_PHP_8_In_Arabic_2022_-__002_-_What_Is_New_And_How_To_Study_The_Course_720P_HD_gmqoa3.mp4',
                'video_duration' => 384,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094238/Screenshot_168_c8mrop.png',
                'is_free' => false,
            ],
            [
                'title' => 'Install php ',
                'description' => 'Install php & Prepare environment.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750877138/Learn_PHP_8_In_Arabic_2022_-__003_-_Install_PHP_And_Prepare_Environment_To_Work_720P_HD_qgevoh.mp4',
                'video_duration' => 707,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094239/Screenshot_169_kbpm3m.png',
                'is_free' => false,
            ],
            [
                'title' => 'Php Tags.',
                'description' => 'Php Tags & Instruction separation.',
                'video_url' => 'https://res.cloudinary.com/dqf3h5hcs/video/upload/v1750877789/Learn_PHP_8_In_Arabic_2022_-__004_-_PHP_Tags_And_Instructions_Separation_720P_HD_ozubbo.mp4',
                'video_duration' => 551,
                'image_url' => 'https://res.cloudinary.com/dqf3h5hcs/image/upload/v1751094240/Screenshot_170_w9ngot.png',
                'is_free' => false,
            ],
        ];

        foreach ($lessons as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course->id]));
        }


        // course 1
        $course1 = Course::create([
            'teacher_id' => 6,
            'category_id' => 4,
            'title' => 'Digital marketing',
            'requirements_to_start' => 'Basic computer literacy and familiarity with internet usage and social media',
            'description' => 'This Digital Marketing course provides a comprehensive introduction to the world of online marketing. Learn how digital platforms like search engines, social media, and email are used to reach and engage customers effectively. Designed for beginners and professionals alike, this course explores key strategies and tools that make digital marketing the most accessible and powerful form of modern promotion.',
            'is_free' => true,
            'price' => 0,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753299485/Major_s3b7v7.jpg',
        ]);

        $lessons1 = [
            [
                'title' => 'What is digital marketing',
                'description' => "Digital Marketing combines the reach and accessibility of the internet to enable us to market our products across the world. In this video, join us on a journey as we tell you about what is digital marketing, the types of digital marketing, and so much more! So, without further ado, let's jump in! ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753299117/Digital_Marketing_In_5_Minutes___What_Is_Digital_Marketing____Learn_Digital_Marketing___Simplilearn_480P_tif2yh.mp4',
                'video_duration' => 324,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356205/Digital_Marketing_In_5_Minutes___What_Is_Digital_Marketing____Learn_Digital_Marketing___Simplilearn_wkhpri.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'introduction to digital marketing',
                'description' => "This Digital Marketing tutorial video will help you learn why Digital Marketing is important, what is Digital Marketing, what are the different types of Digital Marketing and customer lifecycle in Digital Marketing. Digital marketing is the act of promoting products or services with the help of digital devices or technology. In digital marketing, marketers can promote their campaigns on search engines, social media platforms, emails, mobile apps, etc. Now let's get started and learn digital marketing in details on how can someone use these channels to promote their products.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753299346/What_Is_Digital_Marketing____Introduction_To_Digital_Marketing___Digital_Marketing___Simplilearn_480P_xnuktu.mp4',
                'video_duration' => 2253,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356245/sddefault_monbyj.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'how to become a digital marketer',
                'description' => "In this video on Digital Marketing Roadmap 2024, we're diving deep into the essential learning path for aspiring digital marketers. Whether you're a beginner looking to kickstart your career or a seasoned pro aiming to stay ahead, this comprehensive guide will outline the key skills and strategies you need to master. From SEO and content marketing to social media trends and emerging technologies, we'll provide valuable insights to help you thrive in the ever-evolving digital landscape. Join us as we walk through your journey to success in the exciting world of digital marketing!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753299817/Digital_Marketing_Roadmap_2024___How_to_Become_a_Digital_Marketer_in_2024____Roadmap___Simplilearn_720P_HD_r2zhpm.mp4',
                'video_duration' => 618,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356226/digitalmarketingroadmap-240702122853-48e66966-thumbnail_yicsmj.webp',
                'is_free' => false,
            ],
            [
                'title' => 'Digital Marketing Tutorial For Beginners ',
                'description' => "In this lesson, Matt Bailey introduces Marketing Automation—what it is, why it’s important, and how it helps streamline marketing tasks. You’ll learn which tasks can be automated and how automation improves customer acquisition, engagement, and ROI.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300349/Marketing_Automation_Tutorial___Digital_Marketing_Tutorial_For_Beginners___Simplilearn_480P_yk1b2f.mp4',
                'video_duration' => 623,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356266/hq720_mohkdn.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'how to generate leads ',
                'description' => "In this video on Lead Generation Strategies In Digital Marketing, dive into the dynamic world of lead generation with me! We'll unravel the essentials, starting with what lead generation is all about. Get ready to explore the intricacies of the lead generation process, step by step. From understanding the core principles to unveiling effective lead generation strategies, this course is a comprehensive guide for both beginners and seasoned marketers. Join me on this journey to master the art of generating quality leads, boost your business, and elevate your marketing game. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300448/Lead_Generation_Strategies_In_Digital_Marketing___How_To_Generate_Leads_-_Tips___Tricks__Simplilearn_480P_iiceit.mp4',
                'video_duration' => 578,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356273/hq720_1_t3ijgt.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'how to make a digital marketing resume',
                'description' => "In this video, learn how to create a standout Digital Marketing Specialist resume for 2024. We’ll walk you through how to showcase your experience, education, skills, and certifications effectively. Whether you’re a fresher or a seasoned professional, discover practical tips to build a resume that gets noticed in today’s competitive job market. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300569/Digital_Marketing_Specialist_Resume_2024___How_To_Make_A_Digital_Marketing_Resume___Simplilearn_360P_ilizwt.mp4',
                'video_duration' => 673,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356288/hq720_2_wi2nzo.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'blogging for beginners',
                'description' => "In this video, learn how to start a successful blog in 2024. We’ll cover choosing a niche, setting up your domain and hosting, doing SEO keyword research, and using platforms like Pinterest and LinkedIn to drive traffic. You’ll also explore monetization methods like affiliate marketing and sponsored content. Perfect for beginners or anyone looking to refresh their blogging strategy. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300711/How_To_Start_A_Blog_In_2024___Blogging_For_Beginners___Digital_Marketing_Tutorial___Simplilearn_360P_c7rxpb.mp4',
                'video_duration' => 566,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356301/hqdefault_ipdqxe.jpg',
                'is_free' => false,
            ],
        ];

        foreach ($lessons1 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course1->id]));
        }

        // course 2
        $course2 = Course::create([
            'teacher_id' => 7,
            'category_id' => 10,
            'title' => 'adobe premiere pro cc',
            'requirements_to_start' => '"Basic knowledge of how to use a computer (files, folders, drag/drop) , Some understanding of video formats (MP4, MOV) is helpful, Basic understanding of editing terms (like timeline, trim, render) is a plus , Interest in content creation (e.g. YouTube, short films, marketing videos)"',
            'description' => "'Start your video editing journey with one of the most trusted free Adobe Premiere Pro CC courses available on YouTube, taught in Urdu/Hindi by the popular instructor Imran Ali Dina (GFXMentor). This beginner-friendly course walks you through everything from why video editing matters to a full breakdown of Premiere Pro's interface, tools, and editing workflow.'",
            'is_free' => false,
            'price' => 60,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753358291/download_lqel05.jpg',
        ]);

        $lessons2 = [
            [
                'title' => 'Before you Start Learning Adobe Premiere Pro CC',
                'description' => "In this first class of the Adobe Premiere Pro CC series, GFXMentor explains why video editing is important, who should learn it, and what you can achieve with it. You'll also get a brief introduction to the Premiere Pro interface and understand what to expect from the full course. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753358795/Before_you_Start_Learning_Adobe_Premiere_Pro_CC_Class_1_-_Urdu___Hindi_480P_ohhvqb.mp4',
                'video_duration' => 1340,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753358825/maxresdefault_kmiuxg.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Video Details & Project Window',
                'description' => "In this video tutorial, you will learn about the Video Details and the Project Window in Adobe Premiere Pro CC, explained clearly in Urdu/Hindi. This is the second class in the Adobe Premiere Pro CC series designed for beginners. The instructor will guide you through the interface, helping you understand how to organize your media files, navigate the Project Window, and manage video details efficiently to kickstart your video editing journey. Perfect for those who want to learn Premiere Pro in their native language!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753359111/Video_Details___Project_Window_-_Adobe_Premiere_Pro_CC_Class_2_-_Urdu___Hindi_480P_nys00f.mp4',
                'video_duration' => 1066,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753359143/maxresdefault_1_d3v7sl.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Source Window & Download FREE Videos',
                'description' => "In this third class of the Adobe Premiere Pro CC series, learn all about the Source Window and how to effectively use it for previewing and selecting clips before adding them to your timeline. The video also shows you how to download free videos legally to use in your projects. Explained step-by-step in Urdu/Hindi, this tutorial is perfect for beginners who want to enhance their video editing skills and get access to free resources to create amazing content.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753359307/Source_Window___Download_FREE_Videos_-_Adobe_Premiere_Pro_CC_Class_3_-_Urdu___Hindi_480P_vrkziu.mp4',
                'video_duration' => 980,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753359346/maxresdefault_2_gidufh.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'New Sequence and Timeline',
                'description' => "In this fourth lesson of the Adobe Premiere Pro CC series, learn how to create a New Sequence and get familiar with the Timeline panel. This video, presented in Urdu/Hindi, will guide you step-by-step on setting up sequences according to your project needs and how to organize and edit clips on the timeline effectively. Perfect for beginners wanting to master the core workflow of video editing in Premiere Pro.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753359493/New_Sequence_and_Timeline_-_Adobe_Premiere_Pro_CC_Class_4_-_Urdu___Hindi_480P_a4x46c.mp4',
                'video_duration' => 869,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753359521/maxresdefault_3_oculvm.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Selection and Track Selection Tools',
                'description' => "In this fifth class of the Adobe Premiere Pro CC series, learn how to use the Selection Tool and Track Selection Tool to edit your video projects with precision and ease. This tutorial in Urdu/Hindi explains how these essential tools help you select, move, and manage clips on your timeline efficiently. Ideal for beginners looking to improve their editing workflow in Premiere Pro.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753359747/Selection_and_Track_Selection_Tools_-_Adobe_Premiere_Pro_CC_Class_5_-_Urdu___Hindi_480P_r3v5gl.mp4',
                'video_duration' => 536,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753359873/maxresdefault_4_d457dv.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Ripple and Rolling Edit Tools ',
                'description' => "In this sixth lesson of the Adobe Premiere Pro CC series, learn how to use the Ripple Edit Tool and Rolling Edit Tool to make precise adjustments to your video edits. Explained clearly in Urdu/Hindi with English subtitles, this tutorial shows you how to trim clips seamlessly without leaving gaps and how to adjust edit points between clips for smoother transitions. Perfect for beginners aiming to refine their editing skills in Premiere Pro.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753359975/Ripple_and_Rolling_Edit_Tools_-_Adobe_Premiere_Pro_CC_Class_6_-_Urdu___Hindi_Eng_Sub_480P_mdpiir.mp4',
                'video_duration' => 387,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753360028/hq720_pcnp8m.jpg',
                'is_free' => false,
            ],
        ];

        foreach ($lessons2 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course2->id]));
        }

        // course 3
        $course3 = Course::create([
            'teacher_id' => 3,
            'category_id' => 2,
            'title' => 'Full Modern React Tutorial',
            'requirements_to_start' => 'Basic HTML/CSS, strong JavaScript (ES6+) skills including functions, arrays, DOM, fetch, modules, Git familiarity, and ability to manipulate elements and handle events.',
            'description' => "'Hey gang, in this full React tutorial series, I'll take you from novice to ninja. We'll cover all the basics - what React is, setting up, components & routing - before diving into state management, async code, built-in hooks & custom hooks too.'",
            'is_free' => false,
            'price' => 100,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753360346/1750823627870_flpwso.jpg',
        ]);

        $lessons3 = [
            [
                'title' => 'Introduction',
                'description' => "Hey gang, in this complete modern React tutorial we'll learn about React from the ground up - setup, JSX templates, components & events. We'll cover state & the use of hooks, the React Router & also how to handle asynchronous code in components. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753361094/Full_React_Tutorial__1_-_Introduction_480P_vzys0v.mp4',
                'video_duration' => 366,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753361209/maxresdefault_jb7e2n.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Creating a React Application',
                'description' => "In this React tutorial we'll see how to use the create-react-app tool to boilerplate a new React application. We'll also take a tour of the starter project.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753361389/Full_React_Tutorial__2_-_Creating_a_React_Application_480P_s6bkyp.mp4',
                'video_duration' => 781,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753361413/hqdefault_ktugth.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Components & Templates',
                'description' => "Hey gang, in this React tutorial we'll take a look at how components are made and how they return JSX templates (which are then rendered to the browser).",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753361586/Full_React_Tutorial__3_-_Components___Templates_480P_wl8ebt.mp4',
                'video_duration' => 396,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753361600/hqdefault_1_jotqfr.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Dynamic Values in Templates',
                'description' => "In this React tutorial we'll see how to output dynamic values & variables using curly braces { } in our React JSX templates.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753361802/Full_React_Tutorial__4_-_Dynamic_Values_in_Templates_480P_qijsyp.mp4',
                'video_duration' => 331,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753361845/hqdefault_2_qrvhvq.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Multiple Components',
                'description' => "Hey gang, in this React tutorial we'll see how to add additional components to our React application (a navbar component and a homepage component)",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753362640/Full_React_Tutorial__5_-_Multiple_Components_480P_jyto48.mp4',
                'video_duration' => 368,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753362735/maxresdefault_1_guik23.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' adding styles',
                'description' => "Hey gang, in this React tutorial we'll see how to add CSS to our React projects. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753362773/Full_React_Tutorial__6_-_Adding_Styles_480P_nm2gxg.mp4',
                'video_duration' => 399,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753362836/hqdefault_3_hvxlsi.jpg',
                'is_free' => false,
            ],
        ];

        foreach ($lessons3 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course3->id]));
        }

        // course 4
        $course4 = Course::create([
            'teacher_id' => 3,
            'category_id' => 2,
            'title' => 'tailwind CSS',
            'requirements_to_start' => '"Basic HTML , Understanding of elements, tags, and structure (e.g., <div>, <h1>, <p>, etc.) , Knowing how classes, margins, paddings, and colors work will help you understand Tailwind’s utility classes , Basic Understanding of the Web "',
            'description' => "'Welcome to the Tailwind CSS Tutorial, where you'll learn how to build beautiful, responsive websites using Tailwind CSS — a utility-first CSS framework. This tutorial covers everything from installation and setup to creating custom designs using Tailwind’s powerful utility classes. Whether you're a beginner or coming from traditional CSS, this guide will help you speed up your workflow and create clean, modern UIs with ease.'",
            'is_free' => false,
            'price' => 70,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753520900/tailwindcss-1633184775_jtfzab.webp',
        ]);

        $lessons4 = [
            [
                'title' => 'intro & setup',
                'description' => "In this tailwind css tutorial we'll take a look at what tailwind css is, how to use it & set up a new project.  ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753367435/Tailwind_CSS_Tutorial__1_-_Intro___Setup_480P_ii54ns.mp4',
                'video_duration' => 820,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753367516/maxresdefault_dcotkn.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'HTML',
                'description' => "Hey gang, in this tailwind css tutorial we'll create the base html template for our project, so that in future lessons we can just focus on tailwind classes.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753367954/Tailwind_CSS_Tutorial__2_-_HTML_Template_480P_zggvzi.mp4',
                'video_duration' => 601,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753367969/maxresdefault_1_myw8io.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'fonts & colors',
                'description' => "Hey gang, in this tailwind tutorial we'll take a look at some of the font & color utility classes. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753368111/Tailwind_CSS_Tutorial__3_-_Fonts___Colors_480P_oqwoau.mp4',
                'video_duration' => 522,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753368518/maxresdefault_2_a8qs6w.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'margin, padding  & borders',
                'description' => "Hey gang, in this tailwind css tutorial we'll take a look at utility classes for applying margin, padding & borders to elements.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753368799/Tailwind_CSS_Tutorial__4_-_Margin__Padding___Borders_720P_60FPS_vudccl.mp4',
                'video_duration' => 424,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753368873/maxresdefault_3_f5jdu4.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'tailwint config',
                'description' => "Hey gang, in this tailwind css tutorial we'lltake a look at how we can customize our tailwind setup using a tailwind config file. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753369031/Tailwind_CSS_Tutorial__5_-_Tailwind_Config_360P_yxsgtv.mp4',
                'video_duration' => 675,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753369241/maxresdefault_4_bondln.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'custom fonts',
                'description' => "In this tailwind css tutorial we'l take a look at how to use custom fonts with tailwind using our config file. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753369336/Tailwind_CSS_Tutorial__6_-_Custom_Fonts_480P_nnehxz.mp4',
                'video_duration' => 244,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753369349/hqdefault_zubj4w.jpg',
                'is_free' => false,
            ],
        ];

        foreach ($lessons4 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course4->id]));
        }

        // course 5
        $course5 = Course::create([

            'teacher_id' => 10,
            'category_id' => 2,
            'title' => 'Bootstrap 5 Tutorial',
            'requirements_to_start' => 'HTML (Basic to Intermediate) , Understanding tags like <div>, <header>, <nav>, <section>, etc , Using attributes like class, id, href, and src , Basic CSS , How to use class selectors, margins, padding, colors, and basic styling , Basic Understanding of Web Structure ',
            'description' => "'Welcome to the Bootstrap 5 Tutorial – a complete guide to building modern, responsive websites using the latest version of the world’s most popular front-end framework. Whether you're a beginner or upgrading from Bootstrap 4, this course will teach you how to use Bootstrap 5’s powerful components, grid system, utilities, and responsive features to build clean and mobile-friendly web pages.'",
            'is_free' => false,
            'price' => 50,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753384871/lets-talk-about-bootstrap_ocjedt.png',
        ]);

        $lessons5 = [
            [
                'title' => 'Intro & Setup',
                'description' => " Learn how to create a responsive landing page with Bootstrap - using features & component new to Bootstrap 5 (accordion and offcanvas)",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753426030/Bootstrap_5_Crash_Course_Tutorial__1_-_Intro___Setup_480P_lpmfyg.mp4',
                'video_duration' => 427,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753426718/maxresdefault_xxzo7z.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Bootstrap 5 New Features',
                'description' => "Hey gang, in this Bootstrap 5 tutorial you'll learn about all the main new features since version 4 - including the dropping of jQuery (!!!), new utility classes, new components.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753426774/Bootstrap_5_Crash_Course_Tutorial__2_-_Bootstrap_5_New_Features_480P_nvjfu4.mp4',
                'video_duration' => 205,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753426815/hq720_lc1sah.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Colours & Typography',
                'description' => "Hey gang, in this Bootstrap 5 tutorial you'll learn how to make use of the Bootstrap text & headings styles as well as theme colours. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753426954/Bootstrap_5_Crash_Course_Tutorial__3_-_Colours___Typography_480P_edpevy.mp4',
                'video_duration' => 593,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427285/be616a1a-4857-4149-899c-737c40a2cd37_l2vg3v.png',
                'is_free' => false,
            ],
            [
                'title' => 'Buttons & Button Groups',
                'description' => "Hey gang, in this Bootstrap 5 tutorial I'll show you how to use the button classes and the button group component (to group buttons together). ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753427041/Bootstrap_5_Crash_Course_Tutorial__4_-_Buttons___Button_Groups_480P_ohhinr.mp4',
                'video_duration' => 419,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427125/hq720_1_spwq41.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Utility Classes',
                'description' => "Hey gang, in this Bootstrap 5 tutorial I'll show you some of the different utility classes - for things like spacing and border - that we can add to our HTML elements. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753427214/Bootstrap_5_Crash_Course_Tutorial__5_-_Utility_Classes_480P_xibu3i.mp4',
                'video_duration' => 736,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427247/maxresdefault_1_mnveco.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Containers',
                'description' => "Learn how to use containers in this Bootstrap 5 tutorial. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753427359/Bootstrap_5_Crash_Course_Tutorial__6_-_Containers_480P_jlyyit.mp4',
                'video_duration' => 364,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427585/maxresdefault_2_wi8ea9.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Grid Layout (part 1)',
                'description' => "Learn how to use the grid system in Bootstrap 5 - using containers, rows, columns and responsive classes too. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753427672/Bootstrap_5_Crash_Course_Tutorial__7_-_Grid_Layout_part_1_480P_okcxdv.mp4',
                'video_duration' => 717,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427687/hqdefault_gwecoj.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Grid Layout (part 2)',
                'description' => "In this lesson we'll take what we learnt about the grid system in Bootstrap 5 and use it to start our page design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753427823/Bootstrap_5_Crash_Course_Tutorial__8_-_Grid_Layout_part_2_480P_720P_HD_baqxzm.mp4',
                'video_duration' => 493,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753427838/maxresdefault_3_eu8goj.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Navbars',
                'description' => "In this Bootstrap 5 tutorial you'll learn how to use the navbar component and we'll add it to our page design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753428040/Bootstrap_5_Crash_Course_Tutorial__9_-_Navbars_480P_720P_HD_ly9gnk.mp4',
                'video_duration' => 764,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428109/maxresdefault_4_cd23gi.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Cards',
                'description' => "Hey gang, in this Bootstrap tutorial you'll learn how to use the Card component - in our site we'll use it for te pricing options. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753428749/Bootstrap_5_Crash_Course_Tutorial__10_-_Cards_480P_720P_HD_t7tyes.mp4',
                'video_duration' => 744,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428123/maxresdefault_5_r2x9tp.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Accordions',
                'description' => "In this Bootstrap tutorial we'll look at one of the new components of Bootstrap 5 - the accordion component. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753429006/Bootstrap_5_Crash_Course_Tutorial__11_-_Accordions_480P_720P_HD_lhdric.mp4',
                'video_duration' => 719,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428145/maxresdefault_6_uulrng.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'List Groups',
                'description' => "In this video, you'll learn how to use List Groups in Bootstrap 5 to display series of content in a flexible and stylish format. We’ll explore basic list groups, list groups with badges, linked items, and how to make them interactive with JavaScript components. Whether you’re building navigation menus, task lists, or content previews, list groups provide an easy and responsive solution",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753429148/Bootstrap_5_Crash_Course_Tutorial__12_-_List_Groups_480P_720P_HD_lw4mvc.mp4',
                'video_duration' => 324,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428174/maxresdefault_7_tcbzzy.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Bootstrap Icons',
                'description' => "Hey gang, in this bootstrap tutorial we'll take a look at the icon library and how to use icons in our web page. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753429272/Bootstrap_5_Crash_Course_Tutorial__13_-_Bootstrap_Icons_480P_720P_HD_t4qr7y.mp4',
                'video_duration' => 274,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428193/mqdefault_mmqbe6.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Working with Forms',
                'description' => "In this tutorial, you'll learn how to create and style beautiful, responsive forms using Bootstrap 5. Forms are a core part of any website — for user signups, logins, contact pages, and more. This video will guide you through the latest Bootstrap classes to build fully functional and clean-looking forms with ease.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753429408/Bootstrap_5_Crash_Course_Tutorial__14_-_Working_with_Forms_480P_720P_HD_int6az.mp4',
                'video_duration' => 845,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428205/maxresdefault_8_cp6s3c.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Tooltips',
                'description' => "In this video, you'll learn how to add interactive tooltips to your website using Bootstrap 5. Tooltips are small popups that appear when users hover or focus on an element — perfect for showing extra information without cluttering the UI.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753429526/Bootstrap_5_Crash_Course_Tutorial__15_-_Tooltips_480P_720P_HD_a9n1tq.mp4',
                'video_duration' => 388,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428233/maxresdefault_9_nwloaz.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Modals',
                'description' => "In this lesson, you’ll learn how to create and control modals using Bootstrap 5 — those sleek popup windows commonly used for alerts, forms, confirmations, and more. Bootstrap makes it easy to add modals to your project with just a few lines of code and no custom JavaScript required.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753430348/Bootstrap_5_Crash_Course_Tutorial__16_-_Modals_480P_720P_HD_g4nqym.mp4',
                'video_duration' => 473,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428245/maxresdefault_10_dll4oj.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Offcanvas',
                'description' => "Hey gang, in this Bootstrap5 tutorial you'll learn about a new sidebar component - the Offcanvas. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753430183/Bootstrap_5_Crash_Course_Tutorial__17_-_Offcanvas_480P_720P_HD_ymtkp7.mp4',
                'video_duration' => 356,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428274/maxresdefault_11_pg6sb1.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Dropdowns',
                'description' => "Hey gang, in this bootstrap tutorial I'll show you how to use the dropdown component in our sidebar (offcanvas). ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753459250/Bootstrap_5_Crash_Course_Tutorial__18_-_Dropdowns_480P_720P_HD_drtzoi.mp4',
                'video_duration' => 251,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428288/maxresdefault_12_rqdfma.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Customizing Bootstrap',
                'description' => "Hey gang, in this Bootstrap tutorial I'll show you how we can install Bootstrap locally and customize theme variables (like colors) using SASS. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753459347/Bootstrap_5_Crash_Course_Tutorial__19_-_Customizing_Bootstrap_480P_720P_HD_v8zdhu.mp4',
                'video_duration' => 966,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428319/maxresdefault_13_nlr0k3.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Tabs',
                'description' => "Hey gang, in this final Bootstrap 5 tutorial I'll show you how to use the tabs component. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753459459/Bootstrap_5_Crash_Course_Tutorial__20_-_Tabs_480P_720P_HD_ckpxki.mp4',
                'video_duration' => 440,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753428334/maxresdefault_14_ioht45.jpg',
                'is_free' => false,
            ],
        ];

        foreach ($lessons5 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course5->id]));
        }

        // course 6
        $course6 = Course::create([
            'teacher_id' => 3,
            'category_id' => 2,
            'title' => 'SASS Tutorial',
            'requirements_to_start' => 'Basic HTML/CSS, CSS concepts (box model, flexbox), command line basics, code editor, Node.js/npm for SASS, and understanding folder structure. Git knowledge is a plus.',
            'description' => "'Learn how to use SASS to write cleaner, reusable, and modular CSS. In this hands-on course, you'll build your own custom CSS library using powerful SASS features like variables, nesting, mixins, and partials. By the end, you’ll understand how to organize scalable stylesheets and create a maintainable front-end codebase ready for any project.'",
            'is_free' => true,
            'price' => 0,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753467997/dS3YxpCOTR6YQriTs3po_complete-sass-cover_yvlxqj.png',
        ]);

        $lessons6 = [
            [
                'title' => 'Introduction',
                'description' => " Hey gang, in this SASS tutorial series you'll learn how to make your own CSS library with SASS. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467228/SASS_Tutorial_build_your_own_CSS_library__1_-_Introduction_480P_y3qcxe.mp4',
                'video_duration' => 278,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716339/maxresdefault_dxbakg.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Compiling SASS',
                'description' => " In this second video of the SASS tutorial series, we dive into compiling SASS into CSS. Learn how to set up your development environment, install SASS, and use the SASS compiler to convert .scss files into browser-ready .css. Whether you're building a custom CSS library or just want to streamline your stylesheets, this step-by-step guide will help you master the fundamentals of SASS compilation.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467326/SASS_Tutorial_build_your_own_CSS_library__2_-_Compiling_SASS_480P_720P_HD_vvd87w.mp4',
                'video_duration' => 961,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716361/hq720_ei5bqn.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Variables',
                'description' => " Hey gang, in this SASS tutorial we'll learn about SASS variables. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467471/SASS_Tutorial_build_your_own_CSS_library__3_-_Variables_480P_720P_HD_nq6di3.mp4',
                'video_duration' => 481,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716392/hqdefault_kjdxcg.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Partials & @import',
                'description' => " Hey gang, in this SASS tutorial you'll learn how to use partials to organize our code using the @import rule. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467572/SASS_Tutorial_build_your_own_CSS_library__4_-_Partials____import_480P_720P_HD_mieqqv.mp4',
                'video_duration' => 275,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716412/hq720_7_jmiqv4.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Project Structure',
                'description' => " In this SASS tutorial we'll start work on the CSS library by mapping out our project structure. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467674/SASS_Tutorial_build_your_own_CSS_library__5_-_Project_Structure_480P_720P_HD_wsm5ul.mp4',
                'video_duration' => 416,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716442/maxresdefault_1_l63gi2.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Nested Rules',
                'description' => " Hey gang, in this SASS tutorial we'll take a look at nested rules. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467741/SASS_Tutorial_build_your_own_CSS_library__6_-_Nested_Rules_480P_720P_HD_d6z80a.mp4',
                'video_duration' => 461,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716461/maxresdefault_2_xcenzf.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Using Math',
                'description' => " Hey Gang, in this SASS tutorial we'll see how to use math to calculate CSS property values. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467840/SASS_Tutorial_build_your_own_CSS_library__7_-_Using_Math_480P_720P_HD_haihep.mp4',
                'video_duration' => 391,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716475/hq720_1_by37pe.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Maps',
                'description' => "Hey gang, in this SASS tutorial we'll be talking a look at maps and how we can use them to group together several values.  ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753467947/SASS_Tutorial_build_your_own_CSS_library__8_-_Maps_480P_720P_HD_jcgose.mp4',
                'video_duration' => 418,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716525/hq720_3_icenfz.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Loops',
                'description' => "In this SASS tutorial you'll learn how to use loops to generate CSS classes.  ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472055/SASS_Tutorial_build_your_own_CSS_library__9_-_Loops_480P_720P_HD_isiova.mp4',
                'video_duration' => 682,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716551/hq720_4_ss3k75.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Conditionals (@if)',
                'description' => " Hey gang, you'll learn about conditionals (if checks) & how to use them in this SASS tutorial. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472100/SASS_Tutorial_build_your_own_CSS_library__10_-_Conditionals__if_480P_720P_HD_ogfnbv.mp4',
                'video_duration' => 267,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716580/hqdefault_1_ovpb9m.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Parent Selectors',
                'description' => " Hey gang, in this SASS tutorial we'll be taking a look at parent selectors. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472156/SASS_Tutorial_build_your_own_CSS_library__11_-_Parent_Selectors_480P_720P_HD_rvomgl.mp4',
                'video_duration' => 313,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716585/images_cmztpn.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Mixins',
                'description' => "Hey gang, in this SASS tutorial we'll learn how to use mixins to reuse a collection of css properties in other rules.  ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472248/SASS_Tutorial_build_your_own_CSS_library__12_-_Mixins_480P_720P_HD_bmheqh.mp4',
                'video_duration' => 718,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716593/maxresdefault_3_ifsd1v.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Functions',
                'description' => " Hey gang, in this SASS tutorial you'll learn how to use SASS functions. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472327/SASS_Tutorial_build_your_own_CSS_library__13_-_Functions_480P_720P_HD_q4ishm.mp4',
                'video_duration' => 353,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716600/maxresdefault_4_qorje2.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Making Utility Classes',
                'description' => " In episode 14 of the SASS tutorial series, we focus on creating utility classes to build a flexible and reusable CSS library. Utility classes let you apply common styles like margin, padding, text alignment, and more — directly in your HTML — for faster development and better consistency.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472474/SASS_Tutorial_build_your_own_CSS_library__14_-_Making_Utility_Classes_480P_720P_HD_ecrulh.mp4',
                'video_duration' => 849,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716609/maxresdefault_5_tu9tdc.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Media Queries',
                'description' => " Hey gang, in this SASS tutorial you'll learn about breakpoints & responsive styles using media queries & mixins. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753472565/SASS_Tutorial_build_your_own_CSS_library__15_-_Media_Queries_480P_720P_HD_uhafme.mp4',
                'video_duration' => 581,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716615/mqdefault_hekzhw.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Making a Grid System (part 1)',
                'description' => " Hey gang, in this SASS tutorial we'll start to use our media queries to make a simple grid system. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753719073/SASS_Tutorial_build_your_own_CSS_library__16_-_Making_a_Grid_System_part_1_480P_720P_HD_bepxot.mp4',
                'video_duration' => 890,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716620/hq720_5_q6gutd.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Making a Grid System (part 2)',
                'description' => " Hey gang, in this SASS tutorial we'll carry on with our grid system. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753719761/SASS_Tutorial_build_your_own_CSS_library__17_-_Making_a_Grid_System_part_2_480P_720P_HD_cdgpyw.mp4',
                'video_duration' => 548,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716624/images_1_fwmsrv.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Using @extend',
                'description' => " Hey gang, in this SASS tutorial you'll learn how to use the @extend rule. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753719878/SASS_Tutorial_build_your_own_CSS_library__18_-_Using__extend_480P_720P_HD_p1s8jw.mp4',
                'video_duration' => 635,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716631/maxresdefault_6_z4fqxx.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Using the CSS Library',
                'description' => " Hey gang, in this video we'll have a little go at using the CSS library that we have so far. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753719919/SASS_Tutorial_build_your_own_CSS_library__19_-_Using_the_CSS_Library_480P_360P_t47uvk.mp4',
                'video_duration' => 607,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716637/hq720_6_epjder.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Purging CSS',
                'description' => " Hey gang, in this SASS tutorial I'll show you how you can purge any unused CSS from the final compiled CSS file. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753720106/SASS_Tutorial_build_your_own_CSS_library__20_-_Purging_CSS_480P_360P_ezeycs.mp4',
                'video_duration' => 382,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716645/maxresdefault_7_fmlmxv.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Customizing the Library',
                'description' => " Hey gang, in this SASS tutorial I'll show you how to customize the library theme colours and variables. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753720211/SASS_Tutorial_build_your_own_CSS_library__21_-_Customizing_the_Library_480P_360P_nnlr84.mp4',
                'video_duration' => 479,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716649/maxresdefault_8_gaasmt.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Extending the Library Yourself',
                'description' => " In episode 22 of the SASS tutorial series, you'll learn how to extend your CSS library by adding your own custom components, utilities, and design tokens. This video is all about making the library truly yours — scalable, modular, and tailored to your project needs.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753720326/SASS_Tutorial_build_your_own_CSS_library__22_-_Extending_the_Library_Yourself_480P_720P_HD_dcl786.mp4',
                'video_duration' => 225,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753716652/maxresdefault_9_gywico.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons6 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course6->id]));
        }



        // course 7
        $course7 = Course::create([
            'teacher_id' => 10,
            'category_id' => 2,
            'title' => 'Getting started with Sass',
            'requirements_to_start' => 'Basic Knowledge: HTML & CSS , Basic terminal/command line use',
            'description' => 'All the videos in this series look at getting up and running use Dart Sass, including the module system, @forward, @use, and more.',
            'is_free' => false,
            'price' => 40,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753799069/TTgVoW3Q5WPkMBHi2VD59Q_kqueja.jpg',
        ]);

        $lessons7 = [
            [
                'title' => 'Sass with auto-refresh (and more) made easy',
                'description' => " Wanting to start using Sass, but the command line stuff seems scary? Thanks to Parcel, we can get it all up and running pretty painlessly. We will be diving into the command line here, but we're keeping it really easy! ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753798971/Sass_with_auto-refresh_and_more_made_easy_480P_720P_HD_bkizrb.mp4',
                'video_duration' => 1065,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753799520/maxresdefault_1_qcn7ug.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Get your stylesheets more organized with Sass partials',
                'description' => " In this video, learn how to organize your CSS using Sass partials — a powerful feature that helps you break your styles into smaller, manageable files. Say goodbye to messy, monolithic stylesheets and hello to clean, modular code!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753799797/Get_your_stylesheets_more_organized_with_Sass_partials_480P_720P_HD_arcdtr.mp4',
                'video_duration' => 439,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753799811/hq720_urqmqc.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Stop using @import with Sass | @use and @forward explained',
                'description' => " The use of @import has been deprecated in Sass for quite a while now, but a lot of people still use it. In this video, I take a quick look at the replacements you should be using instead, @use and @forward. I just scratch the surface in this one, but it should be enough to get you started!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753800493/Stop_using__import_with_Sass____use_and__forward_explained_480P_sznldr.mp4',
                'video_duration' => 793,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753800512/maxresdefault_mttdmn.jpg',
                'is_free' => false,
            ],
            [
                'title' => '5 Sass features that make it better than vanilla CSS',
                'description' => " A look at nesting, including the parent selector (&), and nesting media queries, as well as mixins, partials, functions, loops, and more. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753801203/5_Sass_features_that_make_it_better_than_vanilla_CSS_480P_720P_HD_fyq3sd.mp4',
                'video_duration' => 1709,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753847047/maxresdefault_2_rytpwd.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Generate custom props & utility classes with Sass',
                'description' => " In this video, you'll learn how to generate custom CSS properties and utility classes using Sass to speed up your workflow and create a flexible design system. Automate repetitive code and make your styles more scalable with Sass features like maps, loops, and mixins.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753847135/Generate_custom_props___utility_classes_with_Sass_480P_720P_HD_hfmiz2.mp4',
                'video_duration' => 1019,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753847174/maxresdefault_3_fa6r7f.jpg',
                'is_free' => false,
            ],
            [
                'title' => '5 tips to learn Sass quickly',
                'description' => " Want to master Sass fast? In this video, discover 5 practical tips to learn Sass more efficiently and start writing smarter, cleaner CSS in no time. Whether you're just getting started or looking to level up your skills, these tips will help you get comfortable with Sass quickly.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753847367/5_tips_to_learn_Sass_quickly_480P_720P_HD_wwcztp.mp4',
                'video_duration' => 609,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753847379/hqdefault_wzgcyn.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons7 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course7->id]));
        }



        // course 8
        $course8 = Course::create([
            'teacher_id' => 3,
            'category_id' => 2,
            'title' => 'JavaScript Tutorials for Beginners in Hindi',
            'requirements_to_start' => 'Basic Understanding of HTML/CSS (optional, but helpful) , Know what are: HTML tags like <h1>, <p>, <a>, etc. CSS styling like color, font-size, margin, etc.',
            'description' => 'You will learn what JavaScript is, how it works in web browsers, and how it’s used to make websites dynamic and user-friendly. Every concept is explained in simple Hindi language, with practical examples and live coding',
            'is_free' => false,
            'price' => 40,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753847895/4e29570a-bb6f-4e23-9065-c8d594ab99a9_pocs2i.jpg',
        ]);

        $lessons8 = [
            [
                'title' => 'Introduction to JavaScript + Setup ',
                'description' => " In this video, we’ll cover the Introduction to JavaScript and walk you through the basic setup you need to start coding right away. Whether you’re a beginner or someone transitioning into web development, this video is your perfect starting point.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753848327/Introduction_to_JavaScript_Setup___JavaScript_Tutorial_in_Hindi__1_480P_npc55f.mp4',
                'video_duration' => 826,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753848435/hqdefault_mob4vr.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Variables in JavaScript',
                'description' => " In this video, you’ll learn all about Variables in JavaScript — one of the most fundamental building blocks in any programming language. We’ll explain what variables are, how to use them, and the differences between var, let, and const — all in simple Hindi with clear coding examples.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753848634/Variables_in_JavaScript___JavaScript_Tutorial_in_Hindi__2_480P_byvlgq.mp4',
                'video_duration' => 814,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753848841/maxresdefault_retven.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'const, let and var in JavaScript',
                'description' =>  "In this video, we’ll focus on one of the most commonly asked and misunderstood topics in JavaScript — the difference between var, let, and const. Understanding how variable declarations work in JavaScript is crucial to avoiding bugs and writing clean, efficient code.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753849080/const__let_and_var_in_JavaScript___JavaScript_Tutorial_in_Hindi__3_480P_b94vze.mp4',
                'video_duration' => 778,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753849112/maxresdefault_1_xxjwhe.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Primitives and Objects in JavaScript',
                'description' => "In this video, we will explore one of the core concepts of JavaScript: Primitives vs Objects.JavaScript has two main categories of data types — Primitive values and Objects. Understanding the difference between these is essential to mastering how JavaScript stores, compares, and manipulates data.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753849185/Primitives_and_Objects_in_JavaScript___JavaScript_Tutorial_in_Hindi__4_480P_i09a1w.mp4',
                'video_duration' => 692,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753849247/hqdefault_1_qqbbef.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'JavaScript Chapter 1 - Practice Set',
                'description' => "In this video, we’ll tackle a Practice Set based on Chapter 1 — covering everything you've learned so far about JavaScript basics.This hands-on coding session is designed to help you strengthen your fundamentals like variables, data types, var, let, const, and primitive vs object data types.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753849438/JavaScript_Chapter_1_-_Practice_Set___JavaScript_Tutorial_in_Hindi__5_480P_nfzmmn.mp4',
                'video_duration' => 745,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753849549/maxresdefault_2_fpjvss.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'JavaScript Operators and Expressions',
                'description' => "In this video, we’ll cover an essential topic in JavaScript programming — Operators and Expressions.Operators are the core of any programming logic. You’ll learn how JavaScript handles different types of operations, from basic arithmetic to comparisons and logical decisions.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753849725/JavaScript_Operators_and_Expressions___JavaScript_Tutorial_in_Hindi__6_480P_ljda0s.mp4',
                'video_duration' => 1406,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753849741/maxresdefault_3_kst8vy.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons8 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course8->id]));
        }


        // course 9
        $course9 = Course::create([
            'teacher_id' => 10,
            'category_id' => 2,
            'title' => 'Typescript Tutorial for Beginners in Hindi',
            'requirements_to_start' => 'Basic knowledge of JavaScript (variables, functions, objects) , Familiarity with HTML and CSS (optional but helpful) , Basic understanding of programming concepts (like variables, data types)',
            'description' => 'Learn TypeScript, a JavaScript superset that adds static typing to catch errors early and write better, more reliable code. Ideal for beginners and JavaScript developers.',
            'is_free' => false,
            'price' => 60,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753850489/3339f6c27e55de8125e406fc55a4f793_sx9uox.jpg',
        ]);

        $lessons9 = [
            [
                'title' => 'Introduction to Typescript with Advantages & Disadvantages',
                'description' => " Welcome to our Typescript tutorial series for beginners in Hindi! In our first video, We will see a comprehensive introduction to Typescript along with its advantages and disadvantages.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753850545/Typescript_Tutorial_in_Hindi__1__Introduction_to_Typescript_with_Advantages___Disadvantages_480P_ewparx.mp4',
                'video_duration' => 647,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753850669/hq720_qonjzy.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Prerequisites, Installation and First Program in Typescript',
                'description' => " Welcome to Part 2 of our TypeScript tutorial series! In this video, we'll guide you through the installation process for TypeScript, show you how to set up your very first TypeScript project, and demonstrate how to run a TypeScript code file",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753851260/TypeScript_Tutorial_in_Hindi__2__Prerequisites__Installation_and_First_Program_in_Typescript_480P_qsrjqf.mp4',
                'video_duration' => 679,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753851405/hqdefault_aj4yl2.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Code Deep Dive, Error Handling & TS Config',
                'description' => " Welcome, Dive deep into TypeScript as we explore code examples, error handling techniques, and the TypeScript configuration file in this comprehensive tutorial. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753851474/TypeScript_Tutorial_in_Hindi__3__Deep_Dive_into_TS_Code__Catching_Errors___Solving___TS_Config_File_480P_lhtczs.mp4',
                'video_duration' => 772,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753851644/hqdefault_1_bjy5xb.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Mastering Type Annotations in TS with Practical Examples and In-depth Q&A',
                'description' => " Enhance your TypeScript skills with our comprehensive video tutorial on type annotations. Discover practical examples and learn the best practices for utilizing type annotations effectively. From variable annotations to function parameters and return types, we cover it all.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753851794/Typescript_Tutorial__4__Mastering_Type_Annotations_in_TS_with_Practical_Examples_and_In-depth_Q_A_480P_m6d2k8.mp4',
                'video_duration' => 1480,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753851858/hqdefault_2_jvfby1.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Typescript Boolean and Bigint Types with Practical Examples',
                'description' => " Throughout the tutorial, we highlight important considerations and limitations when working with Bigint values in Typescript, ensuring you have a comprehensive understanding of their implications.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753851988/_5__Typescript_Boolean_and_Bigint_Types_with_Practical_Examples_Typescript_Tutorial_in_Hindi_480P_feqbyy.mp4',
                'video_duration' => 1059,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753852128/hqdefault_3_eesdyk.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Differences ANY vs UNKOWN Types with Practical Examples',
                'description' => " In this TypeScript tutorial, we will dive into the differences between the any and unknown types in TypeScript. Understanding these differences is crucial for writing robust and type-safe code.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753852230/Typescript_Tutorial__6__Differences_ANY_vs_UNKOWN_Types_with_Practical_Examples_480P_zmxz8w.mp4',
                'video_duration' => 822,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753852297/maxresdefault_yuykjr.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons9 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course9->id]));
        }



        // course 10
        $course10 = Course::create([
            'teacher_id' => 3,
            'category_id' => 2,
            'title' => 'Chakra UI Tutorial',
            'requirements_to_start' => 'Basic knowledge of React and JavaScript/TypeScript',
            'description' => "'Welcome to this Chakra UI tutorial in Hindi!  In this video, you'll learn how to get started with Chakra UI — a powerful, accessible, and customizable component library for React.'",
            'is_free' => false,
            'price' => 80,

            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853750/https___dev-to-uploads.s3.amazonaws.com_uploads_articles_vyqalkjqgs6hiud7ogxf_wsxi2w.webp',
        ]);

        $lessons10 = [
            [
                'title' => 'Introduction & Chakra UI Setup',
                'description' => " In this series, you'll learn all about Chakra UI - a component library for React - and how to use it in your own React applications. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753853897/Chakra_UI_Crash_Course__1_-_Introduction___Chakra_UI_Setup_480P_s6dluk.mp4',
                'video_duration' => 580,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853782/maxresdefault_t73cxr.jpg',
                'is_free' => true,
            ],
            [
                'title' => ' Components & Style Props',
                'description' => " Learn how to use some of the basic Chakra components & how to style them using style props.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854049/Chakra_UI_Crash_Course__2_-_Components___Style_Props_720P_HD_lelkjq.mp4',
                'video_duration' => 881,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853787/hq720_nbtluy.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Flex Layouts',
                'description' => " In this lesson you'll learn how to use the Flex component to create flexbox layouts using Chakra UI. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753853948/Chakra_UI_Crash_Course__3_-_Flex_Layouts_720P_HD_auazme.mp4',
                'video_duration' => 713,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853795/hqdefault_setjxc.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Grid Layouts',
                'description' => " In this lesson we'll take a look at two components Chakra gives us to make grid layouts - Grid & SimpleGrid. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753853911/Chakra_UI_Crash_Course__4_-_Grid_Layouts_720P_HD_szmign.mp4',
                'video_duration' => 680,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853806/maxresdefault_1_t5h7dy.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Responsive Styles',
                'description' => " In this lesson we'll take a look at how to apply some responsive styles in Chakra UI. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854001/Chakra_UI_Crash_Course__5_-_Responsive_Styles_720P_HD_yij5zz.mp4',
                'video_duration' => 448,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853813/maxresdefault_2_vdxuje.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Lists & List Icons',
                'description' => " In this video, we explore how to create beautiful and accessible lists using Chakra UI in React. You’ll learn how to use the List, ListItem, and ListIcon components to create feature-rich UI elements with ease.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854038/Chakra_UI_Crash_Course__6_-_Lists___List_Icons_720P_HD_ypbjfk.mp4',
                'video_duration' => 419,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853823/maxresdefault_3_fwl6ih.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Card Component',
                'description' => " In this Chakra UI lesson we'll use the Card Component to make a list of tasks on the dashboard page. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854174/Chakra_UI_Crash_Course__7_-_Card_Component_720P_HD_czpw9g.mp4',
                'video_duration' => 989,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853835/maxresdefault_4_pxkjlo.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Tabs Component',
                'description' => " In this video, you'll learn how to use the Tabs component in Chakra UI to create clean, interactive tabbed interfaces in your React application. Chakra UI makes it super easy to build accessible and responsive tabs with minimal code",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854050/Chakra_UI_Crash_Course__8_-_Tabs_Component_720P_HD_a3amii.mp4',
                'video_duration' => 387,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853834/maxresdefault_5_b5d2tf.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Form Fields',
                'description' => " In this Chakra UI lesson we'll take a look at some of the form field components & how to use them inside a form. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854202/Chakra_UI_Crash_Course__9_-_Form_Fields_720P_HD_htwbuh.mp4',
                'video_duration' => 704,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853849/maxresdefault_6_b0v3vv.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Toast Component',
                'description' => " In this video, you’ll learn how to use the Toast component in Chakra UI to display beautiful and customizable notifications in your React app. Toasts are perfect for showing success messages, errors, warnings, or any user feedback.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854183/Chakra_UI_Crash_Course__10_-_Toast_Component_720P_HD_fh63hl.mp4',
                'video_duration' => 310,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853848/hqdefault_1_nbb2ma.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Avatars',
                'description' => "In this lesson, we'll take a look at how to use the Avatar component in Chakra UI.  ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854109/Chakra_UI_Crash_Course__11_-_Avatars_720P_HD_czapph.mp4',
                'video_duration' => 314,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853850/maxresdefault_7_k49awe.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Customizing the Theme',
                'description' => " Hey all, in this last Chakra UI tutorial we'll look at how we can customize the default theme values (things like fonts, sizes, colours, etc). ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753854212/Chakra_UI_Crash_Course__12_-_Customizing_the_Theme_720P_HD_hyt06r.mp4',
                'video_duration' => 404,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753853849/hq720_1_tkr26a.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons10 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course10->id]));
        }

        // course 11
        $course11 = Course::create([
            'teacher_id' => 5,
            'category_id' => 5,
            'title' => 'Beginners guide to Graphic Design | 45 Episode FREE Series',
            'requirements_to_start' => 'Basic computer skills , Any design tool: Canva, Photopea, Figma, or Adobe apps , No prior design experience needed!',
            'description' => 'Welcome to this beginners guide series to Graphic Design.Join me as I discuss a series of graphic design topics.From what graphic design is, Skills to be a graphic designer, Design theory, Education you need, equipment you need, to the graphic design portfolio and interview advice, this series is for anyone at any level.',
            'is_free' => true,
            'price' => 0,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021879/mini_magick20190129-23060-1ustubt2_thjqhe.png',
        ]);

        $lessons11 = [
            [
                'title' => 'Beginners Guide to Graphic Design',
                'description' => " Welcome to this beginners guide series to Graphic Design. If you're interested in Graphic Design and considering becoming a graphic designer then join me as I discuss a series of graphic design topics across 45 episodes.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021924/Beginners_Guide_to_Graphic_Design___45_Episode_FREE_Series_480P_t41een.mp4',
                'video_duration' => 210,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021878/hqdefault_dotpjq.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'What is Graphic Design?',
                'description' => " In this video I am going to attempt to answer this question and give you my take on it from my experience. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021930/What_is_Graphic_Design__Ep1_45_Beginners_Guide_to_Graphic_Design_480P_f2c5qb.mp4',
                'video_duration' => 407,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021878/default_uflkhg.jpg',
                'is_free' => true,
            ],
            [
                'title' => '‘Line’ Visual element of Graphic Design ',
                'description' => " In this video I am going to discuss the first key visual element, and discuss ‘Line’ as a visual element in Graphic design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021942/_Line__Visual_element_of_Graphic_Design___Design_theory_Ep2_45_Beginners_guide_to_Graphic_Design_480P_kr2wfe.mp4',
                'video_duration' => 462,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021879/hqdefault_1_bwoj5o.jpg',
                'is_free' => true,
            ],
            [
                'title' => '‘Colour’ Visual element of Graphic Design',
                'description' => " In this video I am going to discuss the second key visual element, and discuss ‘Colour’ as a visual element in Graphic design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021945/_Colour__Visual_element_of_Graphic_Design___Design_theory_Ep3_45_Beginners_guide_to_Graphic_Design_480P_vnlfua.mp4',
                'video_duration' => 443,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021878/hq720_uwt0ni.jpg',
                'is_free' => true,
            ],
            [
                'title' => '‘Shape’ Visual element of Graphic Design',
                'description' => " In this video I am going to discuss the third key visual element, and discuss ‘Shape’ as a visual element in Graphic Design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021936/_Shape__Visual_element_of_Graphic_Design___Design_theory_Ep4_45_Beginners_guide_to_Graphic_Design_480P_hfpgcd.mp4',
                'video_duration' => 562,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021878/sddefault_ezzp2p.jpg',
                'is_free' => true,
            ],
            [
                'title' => '‘Texture’ Visual element of Graphic Design',
                'description' => " In this video I am going to discuss the fourth key visual element, and discuss ‘Texture’ as a visual element in Graphic Design. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754021942/_Texture__Visual_element_of_Graphic_Design_Ep5_45_Beginners_guide_to_Graphic_Design_480P_zgwu3n.mp4',
                'video_duration' => 378,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754021878/hqdefault_2_nxdwdy.jpg',
                'is_free' => true,
            ],

        ];

        foreach ($lessons11 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course11->id]));
        }


        // course 12
        $course12 = Course::create([
            'teacher_id' => 4,
            'category_id' => 3,
            'title' => 'Dart Crash Course',
            'requirements_to_start' => 'Basic Programming Knowledge (Optional but Helpful) , Variables and data types , Loops and conditionals , Functions and basic OOP concepts (classes, objects)',
            'description' => 'A fast-paced introduction to Dart — Google’s modern, object-oriented language used in Flutter. Perfect for beginners or developers looking to learn Dart quickly.',
            'is_free' => false,
            'price' => 80,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068647/featured_bjokyt.png',
        ]);

        $lessons12 = [
            [
                'title' => 'What is Dart?',
                'description' => " Learn what Dart is, why it was created by Google, and where it’s used today — especially in Flutter development.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754069152/Dart_Crash_Course__1_-_What_is_Dart__480P__1_eotjkt.mp4',
                'video_duration' => 338,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068641/mqdefault_hkykoq.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Dart Basics',
                'description' =>  "Get hands-on with the core building blocks of Dart. Learn how to write basic code using variables, data types, functions, and control flow.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754069410/Dart_Crash_Course__2_-_Dart_Basics_480P_rqdizd.mp4',
                'video_duration' => 694,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068947/hqdefault_lmmtza.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Type Annotations',
                'description' => " Learn how Dart uses type annotations to make your code safer and more predictable.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754069635/Dart_Crash_Course__3_-_Type_Annotations_720P_HD_gklqzc.mp4',
                'video_duration' => 432,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068660/hqdefault_1_dtzgwu.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Functions',
                'description' => " Understand how functions work in Dart and how to use them to organize and reuse code.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754070030/Dart_Crash_Course__4_-_Functions_720P_HD_odbf8b.mp4',
                'video_duration' => 547,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068944/hqdefault_2_hzd236.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Lists & Sets',
                'description' => " Learn how to work with collections in Dart using Lists and Sets to store and manage groups of data.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754070304/Dart_Crash_Course__5_-_Lists___Sets_720P_HD_alqmsg.mp4',
                'video_duration' => 620,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068641/maxresdefault_lduudv.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Control Flow',
                'description' => " Master Dart's control flow tools to make decisions and repeat actions in your programs.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754070917/Dart_Crash_Course__6_-_Control_Flow_720P_HD_g7p4i7.mp4',
                'video_duration' => 452,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068646/download_tqbqit.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Maps',
                'description' => " Explore how to use Maps in Dart to store key-value pairs and efficiently organize data.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754071297/Dart_Crash_Course__7_-_Maps_720P_HD_hdbmxg.mp4',
                'video_duration' => 534,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068641/download_1_enjbwt.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Classes',
                'description' => " Learn how to create and use classes in Dart to build reusable, organized, and modular code with object-oriented programming.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754071542/Dart_Crash_Course__8_-_Classes_720P_HD_sk5fas.mp4',
                'video_duration' => 847,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068641/download_2_xfcvhs.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Method Overriding',
                'description' => " Understand how to customize behavior in Dart by overriding methods from a parent class in subclasses.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754071998/Dart_Crash_Course__9_-_Method_Overriding_720P_HD_butphi.mp4',
                'video_duration' => 395,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068642/download_3_nz5p9s.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Generics',
                'description' => " Learn how to write flexible, type-safe code using generics in Dart to work with different data types while avoiding duplication.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754072393/Dart_Crash_Course__10_-_Generics_720P_HD_k900tf.mp4',
                'video_duration' => 487,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068641/maxresdefault_1_mo7nxp.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Async, Await & Futures',
                'description' => " Dive into asynchronous programming in Dart to handle tasks like I/O and network calls without blocking your app.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754072479/Dart_Crash_Course__11_-_Async__Await___Futures_720P_HD_zxpiqm.mp4',
                'video_duration' => 500,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068646/download_uejyvk.png',
                'is_free' => false,
            ],
            [
                'title' => 'Fetching Data',
                'description' => " Learn how to retrieve data from the web or APIs in Dart using asynchronous programming techniques.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754072990/Dart_Crash_Course__12_-_Fetching_Data_720P_HD_ogoh9k.mp4',
                'video_duration' => 810,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754068643/download_4_woynw1.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons12 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course12->id]));
        }


        // course 13
        $course13 = Course::create([
            'teacher_id' => 9,
            'category_id' => 1,
            'title' => 'Django Tutorial ',
            'requirements_to_start' => 'Basic Python knowledge (variables, functions, loops, classes) , Basic HTML/CSS knowledge (for templating and styling) , Familiarity with the command line/terminal',
            'description' => "'Hey gang, in this Django tutorial series, I'll take you right from the start - installing django and setting up a project, right through to creating a blog with user authentication.'",
            'is_free' => false,
            'price' => 60,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159937/75553e863f4071e6567bf5ad9ea967e6_b78h0y.jpg',
        ]);

        $lessons13 = [
            [
                'title' => 'What is Django?',
                'description' => " Hey gang, in this Django tutorial I'll introduce you to what exactly Django isand why we would want to use it as web developers. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159137/Django_Tutorial__1_-_What_is_Django__720P_HD_s44dob.mp4',
                'video_duration' => 228,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159931/download_5_sd0bnx.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Creating a Django Blog',
                'description' => " Hey ninjas, in this tutorial I'll show you how to install django, as well as create a new django project using a django-admin startproject command. We'll also have a quick tour of the starting files in this project. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159207/Django_Tutorial__2_-_Creating_a_Django_Blog_720P_HD_yiikym.mp4',
                'video_duration' => 316,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159937/maxresdefault_x90z4w.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' URLs and Views',
                'description' => " Hey all, in this django tutorial for beginners we'll take a look at the urls.py and the views.py files. Both of these files work in tandem to decipher a URL request made by a browser and to react to it to send a response. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159308/Django_Tutorial__3_-_URLs_and_Views_720P_HD_n230o0.mp4',
                'video_duration' => 699,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159936/hq720_eibo8x.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'HTML Templates',
                'description' => " Hey gang, in this Django tutorial I'll introduce you to django HTML templates, instead of a standard text HttpResponse. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159361/Django_Tutorial__4_-_HTML_Templates_720P_HD_tbhzpv.mp4',
                'video_duration' => 354,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159936/sddefault_ltdofa.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Django Apps',
                'description' => " Hey ninjas, in this Django tutorial I'll explain exactly what django apps are and we we should use them in our project. Apps allow us to split our project up into modular sections. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159524/Django_Tutorial__5_-_Django_Apps_720P_HD_qd7yiu.mp4',
                'video_duration' => 920,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159935/hq720_1_tbwlot.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Django Models',
                'description' => " Hey gang, in this django tutorial I'll introduce you to django models. Models in django are a way for us to define the data which will be stored in our database. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754159601/Django_Tutorial__6_-_Django_Models_720P_HD_wjy5kr.mp4',
                'video_duration' => 547,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754159932/hq720_2_bvnnjr.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons13 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course13->id]));
        }


        // course 14
        $course14 = Course::create([
            'teacher_id' => 5,
            'category_id' => 6,
            'title' => 'Figma & Astro Static Site Build',
            'requirements_to_start' => 'Figma Requirements : Free Figma account , Basic design skills (frames, text, images) , Your site design (from scratch or template) .  Astro Requirements : Basic HTML/CSS/JS knowledge',
            'description' => 'This project involves designing a static website in Figma and developing it using Astro, a modern static site generator. You’ll create a responsive, fast-loading site by converting visual designs into clean, optimized code.',
            'is_free' => false,
            'price' => 90,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302733/0f1a2e6e6757851adccb32838bbecf07_nnddml.jpg',
        ]);

        $lessons14 = [
            [
                'title' => 'Introduction',
                'description' => " In this first part of the series, we introduce the full workflow of building a fast, modern static website using Figma for design and Astro for development.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754160929/Build_a_Static_Site_with_Figma___Astro__1_-_Introduction_480P_g5e1vf.mp4',
                'video_duration' => 214,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302732/sddefault_acaoul.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Design System',
                'description' => " In this part, we’ll create a design system in Figma to establish a solid visual foundation for the site. A design system ensures consistency and speeds up both the design and development process.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754160995/Build_a_Static_Site_with_Figma___Astro__2_-_Design_System_480P_lzt4bd.mp4',
                'video_duration' => 1231,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302731/maxresdefault_s93rms.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Designing the Layout',
                'description' => " In this part, we’ll use the design system created earlier to craft the overall page layout in Figma. This step focuses on visual structure and user flow, laying the foundation for clean, semantic code in Astro.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754161073/Build_a_Static_Site_with_Figma___Astro__3_-_Designing_the_Layout_480P_odow08.mp4',
                'video_duration' => 1624,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302729/download_sou5fn.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Figma Plugins & Final Design',
                'description' => " In this part, we’ll explore powerful Figma plugins that streamline the design-to-development workflow and wrap up the final design of the site. You'll optimize your layout, export assets, and prepare everything for a smooth transition to Astro.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754161207/Build_a_Static_Site_with_Figma___Astro__4_-_Figma_Plugins___Final_Design_480P_flocr9.mp4',
                'video_duration' => 1277,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302728/download_1_txwwt9.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Astro Intro & Setup',
                'description' => " In this part, we shift from design to development by diving into Astro, a blazing-fast static site generator. You’ll get an introduction to how Astro works and set up your local development environment to start building.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754161261/Build_a_Static_Site_with_Figma___Astro__5_-_Astro_Intro___Setup_480P_mtpg1d.mp4',
                'video_duration' => 495,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302726/download_2_vpvhye.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Astro Structure & Components',
                'description' => " Now that your Astro project is set up, it’s time to start building! In this part, we’ll explore Astro’s file structure and begin creating reusable components based on your Figma design.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754161375/Build_a_Static_Site_with_Figma___Astro__6_-_Astro_Structure___Components_480P_c4jthw.mp4',
                'video_duration' => 1413,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302725/download_3_epajl2.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'CSS Setup & Open Props',
                'description' => " In this part, we’ll set up the styling system for your Astro project. You’ll learn how to integrate CSS and use Open Props, a modern, utility-first CSS variables library that simplifies design token management.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754302251/Build_a_Static_Site_with_Figma___Astro__7_-_CSS_Setup___Open_Props_360P_gdwuff.mp4',
                'video_duration' => 2780,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302724/download_4_nqagfq.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Infinite Slider',
                'description' => " In this episode, we dive into creating an infinite slider component for our static site using Astro and designs from Figma. Learn how to seamlessly loop slider items to give users a smooth, continuous scrolling experience. We'll cover:",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754161563/Build_a_Static_Site_with_Figma___Astro__8_-_Infinite_Slider_480P_zl3nmm.mp4',
                'video_duration' => 2123,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302737/download_5_goiemk.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Finishing up & Deployment',
                'description' => " In this final episode of the series, we wrap up our static site project by polishing the last details and preparing everything for deployment. You’ll learn how to:",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754163337/Build_a_Static_Site_with_Figma___Astro__9_-_Finishing_up___Deployment_480P_r4rpmk.mp4',
                'video_duration' => 1440,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754302735/download_6_nk2qpl.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons14 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course14->id]));
        }


        // course 15
        $course15 = Course::create([
            'teacher_id' => 4,
            'category_id' => 3,
            'title' => 'Flutter & Firebase App Build',
            'requirements_to_start' => 'Learn Dart, Flutter UI, state management, Firebase auth, Firestore, storage, async code, NoSQL, mobile lifecycle, and security rules.',
            'description' => "'Hey gang, in this series we'll build a Flutter app from scratch, using Firebase Firestore (a real-time database) and Firebase authentication.'",
            'is_free' => false,
            'price' => 40,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/7b0eb7749e7e76b4db9f8ff43a4b769f.jpg',
        ]);

        $lessons15 = [
            [
                'title' => 'Introduction',
                'description' => " You'll learn what the app will do, the tools we'll use (Flutter, Firebase, Dart), and how Firebase enhances mobile development with features like authentication, database, and cloud storage. Perfect for beginners starting cross-platform app development",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754421320/Flutter___Firebase_App_Tutorial__1_-_Introduction_480P.mp4',
                'video_duration' => 511,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/download_7.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Firebase Setup',
                'description' => " Learn how to create a Firebase project, add config files, and connect to Flutter.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754421601/Flutter___Firebase_App_Tutorial__2_-_Firebase_Setup_720P_HD.mp4',
                'video_duration' => 550,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/download.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Basic App Structure',
                'description' => " Set up main files, widgets, navigation, and prepare your app for Firebase integration.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754421818/Flutter___Firebase_App_Tutorial__3_-_Basic_App_Structure_720P_HD.mp4',
                'video_duration' => 562,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/download_1.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Firebase Auth',
                'description' => " Learn to set up user sign-up, login, and logout using Firebase Auth in your Flutter app.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754421963/Flutter___Firebase_App_Tutorial__4_-_Firebase_Auth_720P_HD.mp4',
                'video_duration' => 654,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/hqdefault.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Anonymous Sign In',
                'description' => " Learn how to enable and implement anonymous user authentication using Firebase in your Flutter app.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422112/Flutter___Firebase_App_Tutorial__5_-_Anonymous_Sign_In_720P_HD.mp4',
                'video_duration' => 562,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418781/download_2.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Custom User Model',
                'description' => " Learn to define and manage a user model in Flutter for storing additional user data from Firebase.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422152/Flutter___Firebase_App_Tutorial__6_-_Custom_User_Model_720P_HD.mp4',
                'video_duration' => 443,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754418782/hqdefault_1.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons15 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course15->id]));
        }


        // course 16
        $course16 = Course::create([
            'teacher_id' => 2,
            'category_id' => 1,
            'title' => 'Next.js & Netlify Identity (auth) Tutorial',
            'requirements_to_start' => 'JavaScript (ES6+) , React basics , Basic understanding of:Components , Props and state , Hooks (especially useState, useEffect) , Familiarity with async/await and HTTP requests (fetch)',
            'description' => 'Learn how to build a modern web app with Next.js and implement user authentication using Netlify Identity. This course covers setting up a Netlify project, enabling Identity, handling sign-up/login, and protecting routes. ',
            'is_free' => true,
            'price' => 0,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422962/2789f100-124f-11eb-867c-530684abd464.png',
        ]);

        $lessons16 = [
            [
                'title' => 'Intro & Setup',
                'description' => " Hey gang, in this Next.js tutorial series we'll make a Next.js site complete with authentication using Netlify Identity. We'll also be using Netlify Functions & we'll deploy the app to Netlify using continuous deployment. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422466/Next.js___Identity_auth_Tutorial__1_Intro___Setup_720P_HD.mp4',
                'video_duration' => 478,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422963/download_3.jpg',
                'is_free' => true,
            ],
            [
                'title' => ' Installing Identity & Deploying',
                'description' => " Hey gang, in this tutorial we'll install the Netlify Identity package locally into our project and also set up continuous deployment. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422582/Next.js___Identity_auth_Tutorial__2_-_Installing_Identity___Deploying_720P_HD.mp4',
                'video_duration' => 355,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754423271/download_glhxwf.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Creating an Auth Context',
                'description' => " Hey gang, in this tutorial we'll create a global auth context for our user state, so that it can be accessed by any other page components in our application. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422672/Next.js___Identity_auth_Tutorial__3_-_Creating_an_Auth_Context_720P_HD.mp4',
                'video_duration' => 802,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754423270/download_1_pqamed.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Signing Up & Logging In',
                'description' => " Hey gang, in this tutorial we'll walk through the sign up & log in flow using the Netlify Identity widget. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422758/Next.js___Identity_auth_Tutorial__4_-_Signing_Up___Logging_In_720P_HD.mp4',
                'video_duration' => 795,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754423271/download_2_w0e3h8.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Logging Out',
                'description' => " Hey gang, in this tutorial we'll see how to log users out of the application. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422600/Next.js___Identity_auth_Tutorial__5_-_Logging_Out_720P_HD.mp4',
                'video_duration' => 407,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422965/download_4.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Conditional Navbar Links',
                'description' => "Hey gang, in this tutorial we'll assess the auth status of the current user and use that to conditionally display either a \"log in\" or \"log out\" link in the navbar.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422707/Next.js___Identity_auth_Tutorial__6_-_Conditional_Navbar_Links_720P_HD.mp4',
                'video_duration' => 531,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422969/download_5.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Netlify Functions',
                'description' => " Hey gang, in this tutorial we'll learn how to use a Netlify function to authenticate a user's request for site data. Netlify functions are cloud functions that can be triggered using an endpoint or other events. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422746/Next.js___Identity_auth_Tutorial__7_-_Netlify_Functions_720P_HD.mp4',
                'video_duration' => 562,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422969/download_6.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Netlify Dev',
                'description' => " Hey gang, in this Next.js & Netlify tutorial we'll explore netlify dev using the netlify CLI. This will allow us to test our serverless functions locally. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422735/Next.js___Identity_auth_Tutorial__8_-_Netlify_Dev_720P_HD.mp4',
                'video_duration' => 452,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754423271/download_7_igtkkf.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Netlify Functions with Identity',
                'description' => " Hey gang, in this tutorial we'll see how netlify functions and netlify identity can work together, so that we can restrict access to data to users not authenticated. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422750/Next.js___Identity_auth_Tutorial__9_-_Netlify_Functions_with_Identity_720P_HD.mp4',
                'video_duration' => 900,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422973/download_8.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Client Side Content Guard',
                'description' => " Hey gang, in this Next.js tutorial we'll put a client-side content guard in place to protect content intended only for authenticated users. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422741/Next.js___Identity_auth_Tutorial__10_-_Client_Side_Content_Guard_720P_HD.mp4',
                'video_duration' => 629,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422975/download_9.jpg',
                'is_free' => true,
            ],
            [
                'title' => ' Invite-Only Registration',
                'description' => " Hey gang, in this tutorial I'll show you how to limit your site registrations to only users who ave been sent an invite link. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422405/Next.js___Identity_auth_Tutorial__11_-_Invite-Only_Registration_720P_HD.mp4',
                'video_duration' => 158,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422986/download_10.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Wrap Up',
                'description' => " Thanks for watching! ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754422397/Next.js___Identity_auth_Tutorial__12_-_Wrap_Up_720P_HD.mp4',
                'video_duration' => 133,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754422986/download_11.jpg',
                'is_free' => true,
            ],

        ];

        foreach ($lessons16 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course16->id]));
        }

        // course 17
        $course17 = Course::create([
            'teacher_id' => 8,
            'category_id' => 9,
            'title' => 'OpenAI Tutorial (the Basics)',
            'requirements_to_start' => 'No advanced skills are required, but you should have : Basic computer literacy – navigating the web, copy/pasting text, creating files.',
            'description' => "'In this OpenAI tutorial series you'll learn the basics of how to leverage AI to make small application that generates text and images'",
            'is_free' => false,
            'price' => 70,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936635/0_nQqimEZCsX6UfdPu_fjur1x.png',
        ]);

        $lessons17 = [
            [
                'title' => 'Intro & Setup',
                'description' => " This lesson walks you through creating an OpenAI account, accessing the platform, and preparing your workspace so you’re ready for hands-on AI experiments.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754936984/OpenAI_Tutorial__1_-_Intro___Setup_480P_ba18qm.mp4',
                'video_duration' => 572,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936633/download_12_fefmiw.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Chat Completion',
                'description' => " In this lesson we'll look at chat completion to replicate a similar behaviour to ChatGPT. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754937473/OpenAI_Tutorial__2_-_Chat_Completion_720P_HD_mlhv1m.mp4',
                'video_duration' => 746,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936634/download_ftf5cw.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Image Generation',
                'description' => " Learn how to create stunning AI-generated images using OpenAI’s image tools. This lesson covers choosing the right prompts, adjusting styles and sizes, and refining results to bring your ideas to life visually.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754937858/OpenAI_Tutorial__3_-_Image_Generation_720P_HD_xlu8fn.mp4',
                'video_duration' => 299,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936634/download_1_xfcgmb.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Making an Express API',
                'description' => " Learn how to build a simple API with Express.js that connects to OpenAI. This lesson walks you through setting up your server, handling requests, and sending AI-generated responses to your application.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1754937011/OpenAI_Tutorial__4_-_Making_an_Express_API_720P_HD_kykowv.mp4',
                'video_duration' => 573,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936634/download_2_elknfq.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Adding a Frontend',
                'description' => " Discover how to create a user-friendly interface for your OpenAI-powered app. This lesson shows you how to connect your frontend to your Express API, send user input to OpenAI, and display AI responses in a clean, interactive design.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755078122/OpenAI_Tutorial__5_-_Adding_a_Frontend_720P_HD_vrqil3.mp4',
                'video_duration' => 869,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1754936634/images_rryba3.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons17 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course17->id]));
        }



        // course 18
        $course18 = Course::create([
            'teacher_id' => 4,
            'category_id' => 3,
            'title' => 'React Native Tutorial for Beginners',
            'requirements_to_start' => 'Basic JavaScript knowledge – understanding variables, functions, and objects.',
            'description' => "'Hey gang, and welcome to your first React Native tutorial for beginners. In this series we'll go from novice to ninja and create a React Native app from scratch.'",
            'is_free' => false,
            'price' => 80,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086529/e92891dc883c4553c9d11bd6f64e1283_sexgm7.jpg',
        ]);

        $lessons18 = [
            [
                'title' => 'Introduction',
                'description' => " first though, we'll get set up and talk about what React Native actually is.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088503/React_Native_Tutorial__1_-_Introduction_480P_neic8w.mp4',
                'video_duration' => 507,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086532/maxresdefault_di4jfk.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Creating a React Native App',
                'description' => " Hey gang, in this React Native tutorial we'll talk about the different way to create aReact Native app, and use Expo to create ours. I'll also show you how to run the app on a real device & android emulator. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088559/React_Native_Tutorial__2_-_Creating_a_React_Native_App_720P_HD_y8potr.mp4',
                'video_duration' => 1128,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086531/download_das1sk.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Views, Text & Styles',
                'description' => " Hey gang, in this React Native tutorial for beginners we'll take a look at 2 buil-in components - the View component and the Text component. We'll also see how to create a 'stylesheet' in React Native too, to style our components. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088751/React_Native_Tutorial__3_-_Views__Text___Styles_720P_HD_ol8zos.mp4',
                'video_duration' => 554,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086529/images_yb9btj.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Using State',
                'description' => " Hey gang, in this React Native tutorial I'll show you how we can use tate in our components. This is very similar to how we would use state in a standard React web app. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088767/React_Native_Tutorial__4_-_Using_State_720P_HD_ydue4r.mp4',
                'video_duration' => 578,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086531/maxresdefault_1_rswlpf.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Text Inputs',
                'description' => " Hey gang, in this React Native tutorial we'll take a look at capturing user input by using Text Input components. These come baked into the React Native library. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088727/React_Native_Tutorial__5_-_Text_Inputs_720P_HD_mbb5os.mp4',
                'video_duration' => 514,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086530/hqdefault_tedlbi.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Lists & ScrollView',
                'description' => " Hey gang, in this React Native tutorial we'll talk about how to display lists of data in our apps. To do this we also need to look at a component called ScrollView, which allows us to scroll through long lists that are bigger than the area available on the screen ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755088754/React_Native_Tutorial__6_-_Lists___ScrollView_720P_HD_e6flcn.mp4',
                'video_duration' => 474,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755086530/download_1_uks9km.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons18 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course18->id]));
        }


        // course 19
        $course19 = Course::create([
            'teacher_id' => 7,
            'category_id' => 7,
            'title' => 'Photography Made Easy - Complete Course by Geographic Photographer',
            'requirements_to_start' => 'Any camera with manual settings , No prior experience needed , Willingness to learn & practice',
            'description' => 'Learn to move beyond Auto mode with award-winning Geographic photographer Chris Bray. Master composition, exposure, aperture, shutter speed, ISO, lighting & more to capture stunning photos with confidence.',
            'is_free' => false,
            'price' => 100,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098151/photography_stock-770x365_nhpgqt.jpg',
        ]);

        $lessons19 = [
            [
                'title' => 'Learn Photography - Simple, Practical',
                'description' => " Intro to my free 10-part photography course! I’ll quickly share how I went from zero to shooting for National Geographic, Australian Geographic, and Discovery. This is your first look at my journey—and what’s coming in the next 9 videos. Like, subscribe, and let’s get started!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755099083/Learn_Photography_-_Simple__Practical_-_Free_Photography_Course_1_10_480P_hxfxyd.mp4',
                'video_duration' => 803,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098153/download_uhmeit.jpg',
                'is_free' => false,
            ],
            [
                'title' => "'Get off 'Auto' mode - Photography Basics'",
                'description' => " Get off 'Auto' mode and take control of your camera! Learn everything from the basics of how your camera works and correct technique through to setting your AF mode, AF points, resolution and more.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755099034/Get_off__Auto__mode_-_Photography_Basics__Photography_Course_2_10_720P_HD_buerzd.mp4',
                'video_duration' => 766,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098151/download_7_ug2mlg.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Top 10 Composition Tips',
                'description' => " Ten easy but powerful rules that'll make your photos look ten times better! Rule of thirds, leading lines, what to look for in a background and more! ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755422080/Top_10_Composition_Tips_-_Photography_Course_3_10_480P_vhh9sf.mp4',
                'video_duration' => 1011,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_4_pq094v.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Perfect Exposure & Metering made EASY',
                'description' => " Are your photos too dark or too bright? What metering mode should you use? What's a Histogram? Learn how to get perfect exposure every time with exposure compensation and so much more ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755426185/Perfect_Exposure___Metering_made_EASY_-_Photography_Course_4_10_360P_cwyxrj.mp4',
                'video_duration' => 1234,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098151/download_2_dtjdcv.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Aperture & Depth of Field made EASY',
                'description' => " At last! Aperture, f/numbers and depth of field explained in a way that makes sense! We look at understanding 'Av mode' / 'A mode' on your camera, some common issues and problems, how to get the best blurry background for portrait photos and a deep depth of field for landscapes, finishing with practical session #2. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755423969/Aperture___Depth_of_Field_made_EASY_-_Photography_Course_5_10_480P_-_Copy_ggyaap.mp4',
                'video_duration' => 1042,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_1_jznfuk.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Shutter Speed & Movement made EASY',
                'description' => " Learn how to freeze a bird in flight, capture the flow of a waterfall, star trails, paint with light, panning, low-light shots and more! This lecture explains how shutter speed effects movement, how to use Tv (S) mode, drive modes etc, finishing with practical session #3. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755422084/Shutter_Speed___Movement_made_EASY_-_Photography_Course_6_10_480P_r7xrjk.mp4',
                'video_duration' => 929,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098151/download_3_xckwfy.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'ISO: What It Is & How To Use It',
                'description' => " What is ISO? How to use it, how NOT to use it, when to use Auto ISO and what is ISO noise? We'll also explore Manual and Bulb mode and finish with the very worthwhile practical session #4. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755422054/ISO__What_It_Is___How_To_Use_It_-_Photography_Course_7_10_480P_ns2kbs.mp4',
                'video_duration' => 720,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098151/download_6_izkah0.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Lighting made EASY: Type, Direction, Flash, White Balance, Filters',
                'description' => " Lighting basics for photography: How types of light (sun, shade, flash etc) affect your shot and how its direction makes your subject look more or less 3D because of shadows etc. We also explore flash, filters, white balance and more. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755426149/Lighting_made_EASY__Type__Direction__Flash__White_Balance__Filters_-_Photography_Course_8_10_360P_i2wz78.mp4',
                'video_duration' => 1057,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_8_is8gmr.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Lenses made EASY! Focal Length, Speed, Stabilizing etc',
                'description' => " Understanding Lenses: What is focal length? What's the Speed of a lens? Stabilization? Standard vs Wide vs Telephoto? What shutter speed can I hand hold? Focusing tips, manual focus MF and much more. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755424555/Lenses_made_EASY__Focal_Length__Speed__Stabilizing_etc_-_Photography_course_9_10_720P_HD_e7xgir.mp4',
                'video_duration' => 803,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_5_woc7yy.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Practical Photography made EASY',
                'description' => " Hard drives & memory cards, sensor cleaning, post-production, getting into the industry and more. This final lecture covers a variety of things I'd hate for someone to do a photography course and not be told. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755422037/Practical_Photography_made_EASY_-_Photography_Course_10_10_720P_HD_gg5op7.mp4',
                'video_duration' => 1044,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_9_ivhtgh.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'LEARN PHOTOGRAPHY FAST ',
                'description' => " Learn photography fast! Award-winning Australian Geographic photographer Chris Bray condenses the world’s most popular course into 30 minutes—covering composition, exposure, aperture, shutter speed, ISO, and lighting.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755426195/LEARN_PHOTOGRAPHY_FAST_-_Complete_Course_in_30_MINUTES_360P_bcsgju.mp4',
                'video_duration' => 1795,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755098152/download_10_nqtufh.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons19 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course19->id]));
        }


        // course 20
        $course20 = Course::create([
            'teacher_id' => 8,
            'category_id' => 8,
            'title' => 'Data Science Foundation Course | Simplilearn',
            'requirements_to_start' => ' Comfortable using a computer, browsing the internet, and handling files , Familiarity with basic algebra, percentages, and simple statistical concepts (mean, median, etc.) , No Coding Experience Required (But Helpful)',
            'description' => 'Start your data science journey with this beginner-friendly course—Learn Python, data analysis, statistics, and intro to machine learning. Covers Pandas, NumPy, Matplotlib & more. Self-paced, practical, and perfect for anyone looking to break into data science or AI.',
            'is_free' => false,
            'price' => 90,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755429358/3bfb9b15eda8bc64fa3cdd3cb9357a88_lfvpmd.jpg',
        ]);

        $lessons20 = [
            [
                'title' => 'Introduction to Data Science Course ',
                'description' => " Start your data science journey with this quick intro. Learn what it is, why it matters, and how it's used in healthcare, finance, and tech. Discover key skills, tools, career paths, and what the course covers.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427771/Lesson_-_1___Introduction_to_Data_Science_Course___Simplilearn_720P_HD_tmjabj.mp4',
                'video_duration' => 74,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755428516/download_ps8t4u.png',
                'is_free' => false,
            ],
            [
                'title' => 'Introduction to Data Science',
                'description' => " Dive deeper into data science fundamentals—understand the data lifecycle, key roles (like data analysts and scientists), and tools used in the field. Get a clear picture of how data drives decisions in real-world industries.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427818/Lesson_-_2___Introduction_to_Data_Science___Simplilearn_720P_HD_vj70ar.mp4',
                'video_duration' => 596,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755429779/download_1_rmqtt8.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'What is Data Science',
                'description' => " Explore the core of data science—what it really means, its key components (data, algorithms, domain knowledge), and how it differs from related fields like AI and machine learning. Real-world examples included.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427834/Lesson_-_3___What_is_Data_Science___Simplilearn_720P_HD_acqg9y.mp4',
                'video_duration' => 2469,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755428520/download_3_dc1soi.jpg',
                'is_free' => false,
            ],
            [
                'title' => ' Data Analyst vs Data Scientist vs Data Engineer',
                'description' => " Understand the key differences between these three in-demand roles—what they do, skills needed, tools used, and career paths. Clear, concise, and perfect for beginners deciding which path to pursue.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427781/Lesson_-_4___Data_Analyst_vs_Data_Scientist_vs_Data_Engineer___Simplilearn_720P_HD_ubtqbu.mp4',
                'video_duration' => 428,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755428519/download_2_to7g06.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Data Science Life Cycle ',
                'description' => " Learn the step-by-step stages of a real data science project: from problem definition and data collection to analysis, modeling, and deployment.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427734/Lesson_-_5___Data_Science_Life_Cycle___Simplilearn_720P_HD_mbijuf.mp4',
                'video_duration' => 1016,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755428516/download_5_so9zbd.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Statistic for Data Science',
                'description' => " Get introduced to key statistical concepts every data scientist needs—mean, median, variance, distributions, and more. Learn how statistics powers data analysis and decision-making.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755427823/Lesson_-_6___Statistic_for_Data_Science___Simplilearn_720P_HD_m4lri5.mp4',
                'video_duration' => 1188,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755428521/download_4_kkz5g7.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons20 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course20->id]));
        }


        // course 21
        $course21 = Course::create([
            'teacher_id' => 8,
            'category_id' => 9,
            'title' => 'Whiteboard Programming',
            'requirements_to_start' => 'No Prior Programming Experience Needed , Basic Understanding of Computers , Willingness to Think Logically , Very Basic Math',
            'description' => 'Strengthen your foundations of programming skills with easy-to-learn whiteboard animations that covering programming, technology, and operations part of application development!',
            'is_free' => true,
            'price' => 0,
            'is_completed' => false,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491720/fac8217d38d0d037fa65c2f59bf5b4c3_zavdvq.jpg',
        ]);

        $lessons21 = [
            [
                'title' => 'Types of ML Models Basics',
                'description' => " Confused about understanding machine learning models? Well, this video will help you grab the basics of each one of them. From what they are, to why they are used, and what purpose do they serve. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491482/All_Machine_Learning_Models_Explained_in_5_Minutes___Types_of_ML_Models_Basics_360P_ev0wmr.mp4',
                'video_duration' => 301,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491722/download_fcftjr.png',
                'is_free' => true,
            ],
            [
                'title' => 'What is Blockchain Technology and How Does it Work',
                'description' => " Wondering what is blockchain? how does blockchain works? or, what makes it so popular? Well, no worries. In this video, I'll share with you what is blockchain technology, its use case, impact, and a few benefits. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491624/What_is_Blockchain_Technology_and_How_Does_it_Work___Blockchain_Explained_in_6_minutes_360P_lqjccl.mp4',
                'video_duration' => 403,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491722/images_ofhr7v.jpg',
                'is_free' => true,
            ],
            [
                'title' => '10 Top Github Repos for Every Developer (Essentials)',
                'description' => " This video will help you discover the most popular GitHub repos & their applications. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491679/10_Top_Github_Repos_for_Every_Developer_Essentials___Best_GitHub_Repositories_360P_wrpkwn.mp4',
                'video_duration' => 274,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491718/images_1_mefrs3.png',
                'is_free' => true,
            ],
            [
                'title' => '11 Top Android Studio Plugins for Faster Development',
                'description' => " The right Android Studio plugins can help make your work more efficient, smarter, and faster. But the ever-growing list of top android studio plugins can be overwhelming. Bearing that in mind, I’ve created a list of most popular Android Studio plugins to ease the selection headache. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491530/11_Top_Android_Studio_Plugins_for_Faster_Development_360P_y3uyiy.mp4',
                'video_duration' => 197,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491719/images_1_z3zn3z.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'What is Neural Network and How it Works',
                'description' => " I created this video to explain neural network in ml. To help you understand the neural network basics and fundamental types of neural network.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491429/What_is_Neural_Network_and_How_it_Works___Neural_Network_Explained_360P_xtutsb.mp4',
                'video_duration' => 225,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491719/images_2_yiqfjh.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'What is Serverless Architecture Explained',
                'description' => " In this video, we’ll talk about what is serverless architecture (also known as serverless computing), how it works, and what are its pros and cons. If you’re someone who’s trying to decide if serverless computing is right for you or not, this video can provide you guidance. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755491678/What_is_Serverless_Architecture_Explained___Faas___Serverless_Computing_Explained_360P_yl84tr.mp4',
                'video_duration' => 175,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755491719/hqdefault_sjkdms.jpg',
                'is_free' => true,
            ],

        ];

        foreach ($lessons21 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course21->id]));
        }


        // course 22
        $course22 = Course::create([
            'teacher_id' => 7,
            'category_id' => 10,
            'title' => 'Video Editing Course',
            'requirements_to_start' => 'Basic Computer Skills : Open and save files , Navigate folders , Install software , Use a mouse and keyboard comfortably',
            'description' => 'Ready to turn your ideas into stunning videos? Welcome to the free Video Editing Course by Raj Photo Editing and Much More — the perfect starting point for absolute beginners who want to master video editing, whether for YouTube, social media, freelancing, or personal projects.',
            'is_free' => false,
            'price' => 60,
            'is_completed' => true,
            'approval_status' => 'approved',
            'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529562/0f90f5efac42bdb5b2f1717671c0bf7e_gtfsm4.jpg',
        ]);

        $lessons22 = [
            [
                'title' => 'VN App',
                'description' => " In this video, you'll learn how to edit videos using the VN app — a complete video editing course in Hindi.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755536258/VIDEO_EDITING_COURSE_VN_App_100__FREE_360P_epnrio.mp4',
                'video_duration' => 1850,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529564/maxresdefault_ugoshc.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Learn Video Editing in Capcut App',
                'description' => " This is a beginner-friendly CapCut course in Hindi for mobile and tablet users. Learn how to edit videos with CapCut — including background changes, sound effects, voiceovers, auto-captions, and English subtitles — explained simply and clearly.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755531317/FREE_Capcut_Course_Learn_Video_Editing_in_Capcut_App_in_Hindi_360P_lf8avz.mp4',
                'video_duration' => 1416,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529558/images_zxydi1.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Alight Motion Video Editing',
                'description' => " This free course covers essential Alight Motion and video editing topics, including: importing videos/audio, trimming, splitting clips, slow motion, green screen, layer visibility, circle videos, keyframes, masking, and moving layers — all explained simply for beginners.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755530965/Alight_Motion_Video_Editing_Course_in_Hindi_Very_Easy_360P_eizwuh.mp4',
                'video_duration' => 1330,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529569/images_1_v7lmxl.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'Basics, Interface, Timeline',
                'description' => " This is the first class of our Premiere Pro tutorial series. We’ll cover the absolute basics of video editing in Adobe Premiere Pro — perfect for beginners just starting out. Get ready to build a strong foundation in one of the most powerful editing tools out there.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755533109/Premiere_Pro_Course_Class_01_Learn_Video_Editing_in_Hindi___Basics__Interface__Timeline_360P_s0xmee.mp4',
                'video_duration' => 916,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529558/hqdefault_rqdl1j.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'SEQUENCES, TRANSITIONS and MORE',
                'description' => " Welcome to the second class of our Premiere Pro course! We’re diving deeper into essential editing techniques and tools. If you’re new to Premiere Pro, this video will help you grow your skills step by step.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755533381/Premiere_Pro_Course_Class_02_Learn_Video_Editing_in_Hindi___SEQUENCES__TRANSITIONS_and_MORE_360P_w45wbr.mp4',
                'video_duration' => 772,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529561/default_rb0jri.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'TRIM, SPLIT, SHORTCUTS and MORE',
                'description' => " In this third tutorial, we continue building your Premiere Pro knowledge with practical editing basics. Designed for beginners who want to learn by doing — each lesson gets you closer to mastering professional video editing.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755533035/Premiere_Pro_Course_Class_03_Learn_Video_Editing_in_Hindi___TRIM__SPLIT__SHORTCUTS_and_MORE_360P_nhmf7k.mp4',
                'video_duration' => 616,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529555/hq720_2_xejhd5.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'KEYBOARD SHORTCUTS',
                'description' => " Learn the most essential keyboard shortcuts in Adobe Premiere Pro to edit faster and smoother! Perfect for beginners, this video covers time-saving tips used by pros — explained in simple Hindi.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755495677/Premiere_Pro_Course_Class_04_Learn_Video_Editing_in_Hindi___KEYBOARD_SHORTCUTS_360P_z6shla.mp4',
                'video_duration' => 441,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529557/hq720_rakjgx.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'TEXT ANIMATIONS',
                'description' => " Learn how to create awesome text animations in Adobe Premiere Pro — no plugins needed! In this class, you'll master adding, styling, and animating text like a pro, with step-by-step guidance in simple Hindi.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755533455/Premiere_Pro_Course_Class_05_Learn_Video_Editing_in_Hindi___TEXT_ANIMATIONS_360P_k5z7wo.mp4',
                'video_duration' => 892,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529564/maxresdefault_1_ybx5yl.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'GREEN SCREEN REMOVE',
                'description' => " Learn how to remove green screen in Adobe Premiere Pro like a pro! In this step-by-step tutorial, you'll master the Ultra Key effect to cleanly remove green backgrounds and replace them with any video or image.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755535401/Premiere_Pro_Course_Class_06_Learn_Video_Editing_in_Hindi___GREEN_SCREEN_REMOVE_360P_un5jof.mp4',
                'video_duration' => 570,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529557/hq720_1_zlrbnz.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Speed Ramping',
                'description' => " Learn how to create smooth speed ramping effects in Adobe Premiere Pro — the professional technique used in movies, reels, and YouTube videos to add drama, impact, and style to your clips!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755535472/Premiere_Pro_Course_Class_07_Learn_Video_Editing_in_Hindi___Speed_Ramping_360P_oargvg.mp4',
                'video_duration' => 761,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529555/hqdefault_1_p9oide.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Ripple Edit, Rolling Edit, Rate Stretch',
                'description' => " Master 3 essential editing tools in Adobe Premiere Pro: Ripple Edit, Rolling Edit, and Rate Stretch — and take your editing precision to the next level!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755539411/Premiere_Pro_Course_Class_08_Learn_Video_Editing___Ripple_Edit__Rolling_Edit__Rate_Stretch_360P_dze8r7.mp4',
                'video_duration' => 726,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529557/hq720_3_rtzgfe.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Essential Graphics',
                'description' => " Learn how to use Essential Graphics Panel in Adobe Premiere Pro — the powerful tool for creating and customizing stunning titles, lower thirds, animated text, and motion graphics — without needing After Effects!",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755535904/Premiere_Pro_Course_Class_09_Essential_Graphics_360P_hw8pjg.mp4',
                'video_duration' => 458,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529563/hqdefault_4_zsc0pb.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Color Grading, Correction, LUTS & more',
                'description' => " Learn how to make your videos look cinematic, professional, and visually stunning using powerful Lumetri Color tools — all explained in simple, beginner-friendly Hindi.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755537217/Premiere_Pro_Course_Class_10_Color_Grading__Correction__LUTS___more_360P_acac63.mp4',
                'video_duration' => 1297,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529558/hqdefault_2_st80iz.jpg',
                'is_free' => false,
            ],
            [
                'title' => 'Audio Editing',
                'description' => " Master Audio Editing in Adobe Premiere Pro with this step-by-step tutorial — designed for beginners who want to make their videos sound as good as they look! ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1755537115/Premiere_Pro_Course_Class_11_Audio_Editing_360P_qdbvcz.mp4',
                'video_duration' => 1006,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1755529559/hqdefault_3_jcyd8b.jpg',
                'is_free' => false,
            ],

        ];

        foreach ($lessons22 as $lesson) {
            Lesson::create(array_merge($lesson, ['course_id' => $course22->id]));
        }

    }

}
