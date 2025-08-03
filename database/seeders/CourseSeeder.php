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

    }

}
