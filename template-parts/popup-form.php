<?php
function popup_form()
{
    ob_start();
    ?>
    <style>
        ul,
        ol {
            list-style-position: inside;
        }

        textarea,
        input[type='text'],
        input[type='button'],
        input[type='submit'],
        input[type='date'] {
            -webkit-appearance: none;
        }

        input:focus,
        select:focus,
        textarea:focus,
        button:focus {
            outline: none;
        }

        .link {
            color: #1980D8;
            cursor: pointer;
        }


        .cP {
            cursor: pointer;
        }

        .flex-center-v {
            display: flex;
            align-items: center;
        }

        /* COMMON STYLES */
        .abt_project {
            min-height: 130px !important;
        }

        .field_one {
            width: 49%;
            /* float: inline-end; */
        }

        .rowwww {
            display: flex;
            justify-content: space-between;
            flex-direction: column;
        }


        .field_two {
            width: 49%;
        }

        .countryy {
            width: 100%;
            /* float: left; */
        }

        .describee_proj {
            /* float: left; */
            /* width: 100%; */
        }

        .wf-form-component {
            padding: 0px;
        }

        .wf-form-paid {
            padding-bottom: 0px;
        }

        .wf-parent {
            padding: 0px;
            height: 100%;
            box-sizing: border-box;
            overflow: auto;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            display: flex;
            border-radius: 15px;
        }

        .paoc-cb-popup-body {
            border-radius: 15px;
        }

        .paoc-padding-20 {
            padding: 0;
        }

        .wf-wrapper * {
            box-sizing: border-box;
        }

        .wf-wrapper {
            width: 100%;
            margin: auto;
            border: none;
            background-color: transparent;
            box-shadow: none;
            padding: 20px;
        }

        .iframe-container {
            height: 100%;
            width: 100%;
            border: none;
            min-height: 365px;
        }

        .wf-logo {
            display: flex;
            margin-bottom: 30px;
            max-height: 60px;
            justify-content: center;
        }

        .wf-logo[data-ux-logo-size='lg'] {
            height: 60px;
        }

        .wf-logo[data-ux-logo-size='md'] {
            height: 50px;
        }

        .wf-logo[data-ux-logo-size='sm'] {
            height: 30px;
        }

        .wf-logo[data-ux-logo-pos='left'] {
            justify-content: left;
        }

        .wf-logo[data-ux-logo-pos='center'] {
            justify-content: center;
        }

        .wf-logo[data-ux-logo-pos='right'] {
            justify-content: right;
        }

        .wf-sec-wrap {
            margin-bottom: 40px;
        }

        .wf-sec-wrap:first-child .wf-sec-head {
            margin-top: 0;
        }

        .wf-sec-head {
            margin-bottom: 20px;
            margin-top: 35px;
        }

        .wf-sec-title {
            font-size: 18px;
            font-weight: bold;
            word-break: break-word;
        }

        .wf-sec-desc {
            margin: 0;
            margin-top: 5px;
            word-break: break-word;
        }

        .wf-row {
            margin-bottom: 20px;
        }

        .wf-row-with-supplementary {
            margin-bottom: -5px;
        }

        .wf-label {
            padding: 7px 0;
            word-break: break-word;
        }

        .wf-field {
            text-align: left;
            word-break: break-word;
            position: relative;
        }

        .wf-field-inner {
            position: relative;
            display: flex;
            flex: 1;
        }

        .wf-field-input:focus {
            border-bottom: 1px solid #1980d8;
        }

        .wf-field-dropdown .wf-field-input:focus {
            border: none;
            /* multipicklist search */
        }

        .wf-input-focus.wf-field::after {
            opacity: 1;
        }

        .wf-input-focus.wf-field::after,
        .wf-field-error-active.wf-field .wf-field-error {
            display: block;
            padding: 10px 0;
        }

        .wf-field-error-active.wf-field .wf-field-input,
        .wf-field-error-active.wf-field .wf-field-dropdown {
            box-shadow: none;
            padding: 5px 0;
        }

        .wf-field-mandatory .wf-field-inner::before {
            content: '';
            position: absolute;
            left: 0px;
            background-color: #ff6a6a;
            width: 0px;
            height: 100%;
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            z-index: 2;
            top: 0;
            bottom: 0;
        }

        .wf-field-mandatory .wf-field-inner.no-results-elem::before {
            height: 98%;
        }

        .wf-field-input,
        .wf-field-dropdown {
            width: 100% !important;
            border-bottom: 1px solid #BDC8D3;
            border-bottom-left-radius: 10px !important;
            padding: 15px 15px 15px 15px !important;
            min-height: 40px;
            font-size: 15px;
            font-family: "Product Sans", Sans-serif;
            background: #FFFFFFCC;
        }

        select:not([data-wform-field='select-multiple']) {
            -webkit-appearance: none;
            -moz-appearance: none;
            background: transparent;
            background-image: url(\"data:image/svg+xml;utf8,<svg fill='black' height='34' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>\");
            background-repeat: no-repeat;
            background-position-x: 99%;
            background-color: #fff;
            min-width: 70px;
        }

        input,
        select {
            background-color: #fff;
        }

        .wf-field-item {
            min-height: 38px;
        }

        .wf-time-field-wrapper {
            display: flex;
            flex: 1;
        }

        .wf-time-field-wrapper select {
            margin-left: 10px;
        }

        .wf-form-component .wf-field-error,
        .wf-form-component .wf-field-help-text {
            text-align: left;
        }

        .wf-field-error {
            color: #FF5050 !important;
            font-size: 12px;
            margin-top: 4px;
            display: none;
            animation: shake 0.82s cubic-bezier(.36, .07, .19, .97) both;
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            perspective: 1000px;
        }

        .wf-field-help-text {
            color: #515159;
            font-size: 12px;
            margin-top: 5px;
        }

        .wf-field-help-text-link {
            text-decoration: none;
        }

        .wf-field-checkbox {
            cursor: pointer;
            border-radius: 3px;
            min-width: 14px;
            min-height: 20px;
            box-sizing: initial;
            accent-color: #1980d8;
            margin-right: 10px;
            margin-bottom: auto;
        }

        .wf-field-dropdown-date {
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }

        .wf-field-dropdown-date {
            border: 1px solid #BDC8D3;
        }

        .wf-field-dropdown-date:hover {
            border: 1px solid #65C199;
        }

        .wform-field-item-upload-input {
            min-height: 5rem;
            background-color: #FBFCFD;
            border: 1px dashed #bdc8d3;
            line-height: 2.1;
            cursor: pointer;
        }

        .wform-field-item-upload-input:focus {
            border: 1px dashed #bdc8d3;
        }

        .wform-file-upload-input-label {
            background-color: #fff;
            background-image: linear-gradient(to top, #F5F8FA, #ffffff);
            color: #212129;
            border-color: #d3dbe3;
            border: 1px solid #d3dbe3;
            border-radius: 4px;
            padding: 0.7rem 2rem;
            font-size: 1.4rem;
            right: 1rem;
            transform: translateY(-50%);
            top: 50%;
            position: absolute;
        }

        input[type='file']::file-selector-button,
        input[type='file']::-webkit-file-upload-button {
            opacity: 0;
            width: 0;
            height: 28px;
        }

        .wf-row[data-ux-field-appearance='captcha'] .wf-field {
            display: flex;
            align-items: center;
        }

        .wform-field-item-captcha-input {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .wf-field-captcha-img-wrap {
            border: 1px solid #BDC8D3;
            border-radius: 4px;
            border-left: 0;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            height: initial;
            overflow: hidden;
            min-width: 120px;
        }

        .wf-field-captcha-img {
            height: 38px;
            width: 100%;
        }

        .reload-img {
            font-size: 23px;
            color: #4B5569;
            margin-right: 5px;
        }

        .reload-captcha {
            margin-left: 10px;
            user-select: none
        }

        .wf-btn {
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
            font-weight: bold;
            font-family: "Product Sans", Sans-serif;
        }

        .wf-btn[data-ux-btn-type='default'] {
            border-radius: 0;
        }

        .wf-btn[data-ux-btn-type='primary'] {
            border-radius: 4px;
        }

        .wf-btn[data-ux-btn-type='secondary'] {
            border-radius: 20px;
        }

        .wform-btn-wrap {
            display: flex;
            margin-top: 0px;
            align-items: center;
            justify-content: center !important;
            flex: 1;
        }

        .wform-poweredby-container {
            position: absolute;
            left: 0;
            bottom: 0;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
            background-color: #23384F;
            font-size: 13px;
            padding: 6px 8px;
            font-family: "Product Sans", Sans-serif;
            display: flex;
            align-items: center;
        }

        .field_two,
        .field_one {
            width: 100%;
        }

        /* ==================== *** Form Alignment *** ==================== */
        .wf-form-component:not([data-ux-form-alignment='top']) .wf-row {
            display: flex;
        }

        .wf-form-component:not([data-ux-form-alignment='top']) .wf-label {
            word-break: break-word;
            width: 30%;
            padding: 1.2rem 2rem 0;
        }

        .wf-form-component[data-ux-form-alignment='left'] .wf-label {
            text-align: left;
            padding-left: 0;
        }

        .wf-form-component[data-ux-form-alignment='right'] .wf-label {
            text-align: right;
        }

        .wf-form-component[data-ux-form-alignment='center'] .wf-label {
            text-align: center;
        }

        .wform-btn-wrap[data-ux-pos='left'] {
            justify-content: flex-start;
        }

        .wform-btn-wrap[data-ux-pos='center'] {
            justify-content: center;
        }

        .wform-btn-wrap[data-ux-pos='right'] {
            justify-content: flex-end;
        }

        .wf-form-component:not([data-ux-form-alignment='top']) .wf-field {
            width: 70%;
        }

        .wf-form-component[data-ux-form-alignment='top'] .wf-label {
            padding-top: 0;
        }

        .wf-form-component[data-ux-form-alignment='top'] .reload-captcha {
            text-align: right;
        }

        .wf-row[data-ux-field-appearance='captcha'] .wf-field-inner {
            height: 38px;
        }

        .wf-row[data-ux-field-appearance='captcha'] .wf-field.wf-field-error-active {
            flex-wrap: wrap;
        }

        .wf-row[data-ux-field-appearance='captcha'] .wf-field-error {
            flex-basis: 100%;
            width: 100%;
        }

        /* ==================== *** Form Alignment ends *** ==================== */

        /* ==================== *** css animations *** ==================== */
        @keyframes shake {

            10%,
            90% {
                transform: translate3d(-1px, 0, 0);
            }

            20%,
            80% {
                transform: translate3d(2px, 0, 0);
            }

            30%,
            50%,
            70% {
                transform: translate3d(-4px, 0, 0);
            }

            40%,
            60% {
                transform: translate3d(4px, 0, 0);
            }
        }

        /* ==================== *** css animations ends *** ==================== */

        /* ==================== *** Mediaquery *** ==================== */
        @media screen and (max-width: 1024px) {
            .wf-wrapper {
                max-width: 100%;
                width: calc(100% - 40px);
                border: 0;
            }

            .wf-field input[type=text],
            .wf-field select,
            .wf-field textarea {
                width: 100% !important;
            }

            .wf-label:empty {
                display: none;
            }

            .wf-field-checkbox {
                min-width: 18px;
                min-height: 18px;
            }
        }

        @media screen and (max-width: 768px) {

            .wf-wrapper {
                max-width: 700px;
                width: calc(100% - 40px);
                border: 0;
            }

            .rowwww {
                flex-direction: column;
            }

            .wf-field input[type=text],
            .wf-field select,
            .wf-field textarea {
                width: 100% !important;
            }

            .wf-label:empty {
                display: none;
            }

            .wf-form-component[data-ux-form-alignment='top'] .wform-btn-wrap {
                justify-content: flex-start;
            }
        }

        @media screen and (max-width: 590px) {

            .field_one {
                width: 100%;
                float: none;
            }

            .field_two {
                width: 100%;
            }

            .wf-parent {
                padding: 20px 0;
            }

            .wf-wrapper {
                width: calc(100% - 40px) !Important;
                border: 0;
            }

            .wf-form-component {
                padding: 0px;
                padding-bottom: 60px;
            }

            .wf-field input[type=text],
            .wf-field select,
            .wf-field textarea {
                width: 100% !important;
            }

            .wf-label:empty {
                display: none;
            }

            .wf-row[data-ux-field-appearance='date-time'] .wf-field-inner {
                flex-direction: column;
            }

            .wf-row[data-ux-field-appearance='date-time'] .wf-time-field-wrapper {
                margin-top: 10px;
            }

            .wf-row[data-ux-field-appearance='date-time'] .wf-field-item:first-child {
                margin-left: 0;
            }

            .wf-row[data-ux-field-appearance='date-time'] .wf-field-item {
                flex: 1;
            }

            .wf-row[data-ux-field-appearance='captcha'] .wf-field {
                flex-direction: column;
            }

            .wf-row[data-ux-field-appearance='captcha'] .reload-captcha {
                margin-left: auto;
            }

            .wf-row[data-ux-field-appearance='captcha'] .wf-field-inner {
                width: 100%;
            }
        }
    </style>
    <iframe id='hidden594187000001527929Frame' name='hidden594187000001527929Frame' style='display: none;'
        class='iframe-container'></iframe>
    <div class='wf-parent'
        style="background-color: transparent; display: flex; align-items: center; justify-content: center; flex-wrap: wrap;">
        <?php
        $upload_dir = wp_upload_dir();
        $upload_url = $upload_dir['baseurl'];
        $site_url = get_site_url();
        ?>
        <div class="md:w-1/2 bg-gradient-to-br from-[#0D4C92] via-[#2E5B69] to-[#102C3C] p-8 md:p-12 hidden md:block">
            <h2 class="text-3xl font-bold text-white mb-2">
                Wait! <span class="bg-clip-text text-transparent bg-gradient-to-r from-[#00FFCA] to-[#00D7FF]">Don’t miss
                    this</span>
            </h2>
            <p class="text-gray-300 mb-8" style="color: #d1d5db">Discover why 680+ global businesses rely on Equitysoft
                Technologies.</p>

            <!-- Testimonial Slider -->
            <div class="swiper testimonialSlider mt-6">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="relative">
                            <div class="text-center mb-2">
                                <div
                                    class="w-20 h-20 rounded-full mx-auto mb-4 border-2 border-[#00FFCA] flex items-center justify-center">
                                    <img src="<?php echo $site_url ?>/wp-content/uploads/2025/06/client-1.webp" alt="client"
                                        class="object-cover">
                                </div>
                                <h4 class="text-white font-bold">Petros</h4>
                                <p style="color: #00ffca">Trustpilot</p>
                            </div>

                            <blockquote class="text-white text-center italic mb-8" style="color: white;">
                                I’ve had the pleasure of working with Equitysoft for several years, and I can confidently
                                say they are an exceptional software development company. Their team consistently delivers
                                high-quality mobile applications that meet and exceed our expectations.
                            </blockquote>
                        </div>
                    </div>

                    <!-- Slide 2 - Add more slides as needed -->
                    <div class="swiper-slide">
                        <div class="relative">
                            <div class="text-center mb-2">
                                <div
                                    class="w-20 h-20 rounded-full mx-auto mb-4 border-2 border-[#00FFCA] flex items-center justify-center">
                                    <img src="<?php echo $site_url ?>/wp-content/uploads/2025/06/client-2.webp" alt="client"
                                        class="object-cover">
                                </div>
                                <h4 class="text-white font-bold">Winfred Antwi</h4>
                                <p class="text-gray-300" style="color: #00ffca">Clutch</p>
                            </div>

                            <blockquote class="text-white text-center italic mb-8" style="color: white;">
                                Equitysoft Technologies Pvt Ltd met all the project timelines, which satisfied the client's
                                needs. They communicated well, and their expertise impressed the client.
                            </blockquote>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="relative">
                            <div class="text-center mb-2">
                                <div
                                    class="w-20 h-20 rounded-full mx-auto mb-4 border-2 border-[#00FFCA] flex items-center justify-center">
                                    <img src="<?php echo $site_url ?>/wp-content/uploads/2025/06/client-3.webp" alt="client"
                                        class="object-cover">
                                </div>
                                <h4 class="text-white font-bold">Mohcine Bouasba</h4>
                                <p class="text-gray-300" style="color: #00ffca">Trustpilot</p>
                            </div>

                            <blockquote class="text-white text-center italic mb-8" style="color: white;">
                                I recently collaborated with Equitysoft Technologies Pvt. Ltd. on a project for Travel, and
                                I couldn’t be more pleased with the experience. From start to finish, the professionalism,
                                dedication, and expertise displayed by the team were exceptional.
                            </blockquote>
                        </div>
                    </div>
                </div>

                <!-- Slider Controls (customized to match your design) -->
                <div class="flex justify-center gap-4 mb-8 swiper-controls">
                    <button
                        class="swiper-prev w-10 h-10 rounded-full bg-[#00FFCA]/10 hover:bg-[#00FFCA]/20 text-white flex items-center justify-center">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button
                        class="swiper-next w-10 h-10 rounded-full bg-[#00FFCA]/10 hover:bg-[#00FFCA]/20 text-white flex items-center justify-center">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Add these to your head or before the closing body tag -->
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const testimonialSwiper = new Swiper('.testimonialSlider', {
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    navigation: {
                        nextEl: '.swiper-next',
                        prevEl: '.swiper-prev',
                    },

                });
            });
        </script>
        <!--<div class="wf-image" style="flex: 1; min-width: 300px; text-align: center;">
        <img src="<?php echo $upload_url; ?>/2025/03/popup-consult-image.webp" alt="Contact Us" style="max-width: 100%; height: auto; border-radius: 10px;">
    </div> -->
        <div class='wf-wrapper rounded-xl md:rounded-none' id='BiginWebToRecordFormDiv594187000001527929'
            style="flex: 1; min-width: 300px;">
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <META HTTP-EQUIV='content-type' CONTENT='text/html;charset=UTF-8'>
            <form id='BiginWebToRecordForm594187000001527929' name='BiginWebToRecordForm594187000001527929'
                class='wf-form-component' data-ux-form-alignment='top'
                style='font-family: "Product Sans", Sans-serif;position: relative;font-size:15px;' method='POST'
                enctype='multipart/form-data' target='hidden594187000001527929Frame'
                onSubmit='javascript:document.charset="UTF-8"; return validateForm594187000001527929()'
                accept-charset='UTF-8'>
                <!-- Do not remove this code. -->
                <input type='text' style='display:none;' name='xnQsjsdp'
                    value='14b5b4625bb1bffa7930e06bcd06233d6410eac45d600fc429466c486f87d5f9' />
                <input type='hidden' name='zc_gad' id='zc_gad' value='' />
                <input type='text' style='display:none;' name='xmIwtLD'
                    value='dbd973f2336db6d2b63fa1dc79d22a401efc9314199d9568033ec616875439527ac9e99e0c3d729bcc4b0759c1a1c773' />
                <input type='text' style='display:none;' name='actionType' value='Q29udGFjdHM=' />
                <input type='hidden' name='rmsg' id='rmsg' value='true' />
                <input type='text' style='display:none;' name='returnURL' value='null' />
                <div id='elementDiv594187000001527929' class='wf-form-wrapper' style="overflow: hidden;">
                    <div class='wf-row'>
                        <div class='wf-field wf-field-mandatory'>
                            <h4 style="font-weight: 600; font-size: 18px;">Tell us what you need, and we'll get back with a
                                cost and timeline estimate</h4>
                        </div>
                    </div>
                    <div class="rowwww">
                        <div class='wf-row field_two'>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input name='First Name' maxlength='40' type='text' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)'
                                        placeholder="First Name" />
                                </div>
                            </div>
                        </div>
                        <div class='wf-row field_one'>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input name='Last Name' maxlength='80' type='text' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)'
                                        placeholder="Last Name" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class='wf-row'>
                        <div class='wf-field wf-field-mandatory'>
                            <div class='wf-field-inner'>
                                <input fvalidate='true' ftype='mobile' name='Mobile' maxlength='30' type='text' value=''
                                    class='wf-field-item wf-field-input' oninput='removeError(this)'
                                    placeholder="Phone Number" />
                            </div>
                            <div class='wf-field-help-text wf-row-with-supplementary'>&#x2b; Country code &amp; Phone
                                Number
                            </div>
                        </div>
                    </div>

                    <div class='wf-row'>
                        <div class='wf-field wf-field-mandatory'>
                            <div class='wf-field-inner'>
                                <input fvalidate='true' ftype='email' name='Email' maxlength='100' type='text' value=''
                                    class='wf-field-item wf-field-input' oninput='removeError(this)'
                                    placeholder="Your E-Mail" />
                            </div>
                        </div>
                    </div>
                    <div class='wf-row describee_proj'>
                        <div class='wf-field wf-field-mandatory'>
                            <div class='wf-field-inner'>
                                <textarea name='Description' maxlength='32000' type='text'
                                    class='wf-field-item wf-field-input' style='resize: none;' oninput='removeError(this)'
                                    placeholder="Message"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class='wf-row' style='display:none;' ;>
                        <div class='wf-label'>Platform</div>
                        <div class='wf-field'>
                            <div class='wf-field-inner'>
                                <input name='CONTACTCF3' maxlength='255' type='text' value='Website-Inquery'
                                    class='wf-field-item wf-field-input' oninput='removeError(this)' />
                            </div>
                        </div>
                    </div>
                    <div class='wform-btn-wrap' data-ux-pos='left'>
                        <input id='formsubmit' type='submit' class='wf-btn' data-ux-btn-type='default'
                            style='background-color:#295768; color: #fff; border: 0px solid; width: 120px; border-radius:30px;'
                            value='Submit' />
                    </div>
                </div>
                <div id="success-message" style="display: none; color: green; font-weight: bold; margin-top: 15px;">
                    Thank you! Your submission has been received.
                </div>
            </form>
        </div>
    </div>
    <script>
        var mndFileds = new Array('First\x20Name', 'Last\x20Name', 'Email', 'Mobile', 'Description');
        var fldLangVal = new Array('First Name', 'Last Name', 'E-mail', 'Phone Number', 'Message');
        var wfInnerWidth = window.innerWidth;
        if (wfInnerWidth <= 768) {
            document.forms['BiginWebToRecordForm594187000001527929'].setAttribute('data-ux-form-alignment', 'top');
        }
        var name = '';
        var email = '';
        function removeError(fieldObj) {
            var parentElement = fieldObj.closest('.wf-field'),
                childEle = parentElement.getElementsByClassName('wf-field-error')[0];
            if (childEle) {
                parentElement.classList.remove('wf-field-error-active');
                parentElement.removeChild(parentElement.getElementsByClassName('wf-field-error')[0]);
                parentElement.parentElement.classList.remove('wf-row-with-supplementary');
            }
        }
        function setError(fieldObj, label) {
            var parentElement = fieldObj.closest('.wf-field'),
                childEle = parentElement.getElementsByClassName('wf-field-error')[0];
            if (!childEle) {
                var spanEle = document.createElement('p');
                spanEle.setAttribute('class', 'wf-field-error wf-row-with-supplementary');
                spanEle.innerHTML = label;
                parentElement.append(spanEle);
                parentElement.classList.add('wf-field-error-active');
                parentElement.parentElement.classList.add('wf-row-with-supplementary');
            }
        }
        function validateFields594187000001527929() {
            var isReturn = true;
            var form = document.forms['BiginWebToRecordForm594187000001527929'];

            if (!form) {
                console.error("Form not found: BiginWebToRecordForm594187000001527929");
                return false;
            }

            var validateFld = form.querySelectorAll('[fvalidate="true"]');

            for (var i = 0; i < validateFld.length; i++) {
                var validateFldVal = validateFld[i].value.trim();

                if (validateFldVal !== '') {
                    var labelElement = validateFld[i].closest('.form-group')?.querySelector('.wf-label');
                    var fLabel = labelElement ? labelElement.innerHTML : "Field"; // Default label if not found

                    switch (validateFld[i].getAttribute('ftype')) {
                        case 'email':
                            if (!validateFldVal.match(/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/)) {
                                setError(validateFld[i], `Enter a valid ${fLabel}`);
                                isReturn = false;
                            }
                            break;
                        case 'number':
                            if (!validateFldVal.match(/^\d+$/)) {
                                setError(validateFld[i], `Enter a valid ${fLabel}`);
                                isReturn = false;
                            }
                            break;
                        case 'double':
                            if (!validateFldVal.match(/^\d+(\.\d{1,2})?$/)) {
                                setError(validateFld[i], `Enter a valid ${fLabel}`);
                                isReturn = false;
                            }
                            break;
                        case 'mobile':
                            if (!validateFldVal.match(/^[0-9a-zA-Z+().\-\s]+$/)) {
                                setError(validateFld[i], `Enter a valid ${fLabel}`);
                                isReturn = false;
                            }
                            break;
                    }
                }
            }
            return isReturn;
        }

        function checkMandatory594187000001527929(event) {
            var isReturn = true;
            var isNotCaptcha = false;

            for (var i = 0; i < mndFileds.length; i++) {
                var fieldObj = document.forms['BiginWebToRecordForm594187000001527929'][mndFileds[i]];
                if (fieldObj) {
                    if (fieldObj.value.trim().length == 0) {
                        if (fieldObj.type == 'file') {
                            setError(fieldObj, 'Please select a file to upload.');
                            isReturn = false;
                        } else {
                            setError(fieldObj, fldLangVal[i] + ' cannot be empty');
                            isReturn = false;
                        }
                    } else if (fieldObj.nodeName == 'SELECT') {
                        if (fieldObj.options[fieldObj.selectedIndex].value == '-None-') {
                            setError(fieldObj, fldLangVal[i] + ' cannot be none.');
                            isReturn = false;
                        }
                    } else if (fieldObj.type == 'checkbox') {
                        if (!fieldObj.checked) {
                            setError(fieldObj, 'Please accept ' + fldLangVal[i]);
                            isReturn = false;
                        }
                    }
                }
            }

            isNotCaptcha = true;
            if (!validateFields594187000001527929()) {
                isReturn = false;
            }

            if (!isReturn) {
                var errEle = document.getElementsByClassName('wf-field-error');
                if (errEle && errEle.length > 0) {
                    var inputEle = errEle[0].parentElement.querySelector('input, select');
                    if (inputEle) {
                        inputEle.focus();
                    }
                }

                // ✅ Prevent form submission
                if (event) {
                    event.preventDefault();
                }
            } else if (isNotCaptcha) {
                document.getElementById('formsubmit').disabled = true;
            }

            return isReturn;
        }

        document.getElementById('BiginWebToRecordForm594187000001527929').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default submission

            if (!checkMandatory594187000001527929(event)) {
                return; // Stop execution if validation fails
            }

            setTimeout(function () {
                let successMessage = document.getElementById('success-message');
                successMessage.style.display = 'block';

                // Reset the form fields
                document.getElementById('BiginWebToRecordForm594187000001527929').reset();

                // Fade out the success message after 3 seconds
                setTimeout(function () {
                    successMessage.style.opacity = '1';
                    let fadeEffect = setInterval(function () {
                        if (successMessage.style.opacity > '0') {
                            successMessage.style.opacity -= '0.1';
                        } else {
                            clearInterval(fadeEffect);
                            successMessage.style.display = 'none';
                        }
                    }, 100);
                }, 3000);
            }, 1000);
        });

    </script>
    <script id='wf_script'
        src='https://bigin.zoho.in/crm/WebformScriptServlet?rid=dbd973f2336db6d2b63fa1dc79d22a401efc9314199d9568033ec616875439527ac9e99e0c3d729bcc4b0759c1a1c773gid14b5b4625bb1bffa7930e06bcd06233d6410eac45d600fc429466c486f87d5f9'></script>
    <?php
    return ob_get_clean();
}
add_shortcode('popup_form', 'popup_form');
?>