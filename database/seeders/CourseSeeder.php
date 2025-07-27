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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
                'is_free' => true,
            ],
            [
                'title' => 'Digital Marketing Tutorial For Beginners ',
                'description' => "In this lesson, Matt Bailey introduces Marketing Automation—what it is, why it’s important, and how it helps streamline marketing tasks. You’ll learn which tasks can be automated and how automation improves customer acquisition, engagement, and ROI.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300349/Marketing_Automation_Tutorial___Digital_Marketing_Tutorial_For_Beginners___Simplilearn_480P_yk1b2f.mp4',
                'video_duration' => 623,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356266/hq720_mohkdn.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'how to generate leads ',
                'description' => "In this video on Lead Generation Strategies In Digital Marketing, dive into the dynamic world of lead generation with me! We'll unravel the essentials, starting with what lead generation is all about. Get ready to explore the intricacies of the lead generation process, step by step. From understanding the core principles to unveiling effective lead generation strategies, this course is a comprehensive guide for both beginners and seasoned marketers. Join me on this journey to master the art of generating quality leads, boost your business, and elevate your marketing game. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300448/Lead_Generation_Strategies_In_Digital_Marketing___How_To_Generate_Leads_-_Tips___Tricks__Simplilearn_480P_iiceit.mp4',
                'video_duration' => 578,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356273/hq720_1_t3ijgt.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'how to make a digital marketing resume',
                'description' => "In this video, learn how to create a standout Digital Marketing Specialist resume for 2024. We’ll walk you through how to showcase your experience, education, skills, and certifications effectively. Whether you’re a fresher or a seasoned professional, discover practical tips to build a resume that gets noticed in today’s competitive job market. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300569/Digital_Marketing_Specialist_Resume_2024___How_To_Make_A_Digital_Marketing_Resume___Simplilearn_360P_ilizwt.mp4',
                'video_duration' => 673,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356288/hq720_2_wi2nzo.jpg',
                'is_free' => true,
            ],
            [
                'title' => 'blogging for beginners',
                'description' => "In this video, learn how to start a successful blog in 2024. We’ll cover choosing a niche, setting up your domain and hosting, doing SEO keyword research, and using platforms like Pinterest and LinkedIn to drive traffic. You’ll also explore monetization methods like affiliate marketing and sponsored content. Perfect for beginners or anyone looking to refresh their blogging strategy. ",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753300711/How_To_Start_A_Blog_In_2024___Blogging_For_Beginners___Digital_Marketing_Tutorial___Simplilearn_360P_c7rxpb.mp4',
                'video_duration' => 566,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753356301/hqdefault_ipdqxe.jpg',
                'is_free' => true,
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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
                'is_free' => false,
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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
                'is_free' => false,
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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
                'is_free' => false,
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
            'student_completed_count' => 0,
            'status' => 'incomplete',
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
                'is_free' => false,
            ],
            [
                'title' => 'Bootstrap 5 New Features',
                'description' => "Hey gang, in this Bootstrap 5 tutorial you'll learn about all the main new features since version 4 - including the dropping of jQuery (!!!), new utility classes, new components.",
                'video_url' => 'https://res.cloudinary.com/dgxlkhjw6/video/upload/v1753426774/Bootstrap_5_Crash_Course_Tutorial__2_-_Bootstrap_5_New_Features_480P_nvjfu4.mp4',
                'video_duration' => 205,
                'image_url' => 'https://res.cloudinary.com/dgxlkhjw6/image/upload/v1753426815/hq720_lc1sah.jpg',
                'is_free' => false,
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


    }

}
