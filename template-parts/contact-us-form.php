<?php
function contact_us_form()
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
        input[type="number"],
        input[type='button'],
        input[type='submit'],
        input[type='date'] {
            -webkit-appearance: none;
            color: white;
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
            color: #d1d5db;
        }

        .wf-field {
            text-align: left;
            word-break: break-word;
            border: 0;
            position: relative;
        }

        .wf-field-inner {
            position: relative;
            display: flex;
            flex: 1;
        }

        .wf-field-input:focus {
            border: 1px solid #1980d8;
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
            border: none;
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
            border: 1px solid #ffffff1a !important;
            border-radius: 10px !important;
            padding: 15px 15px 15px 15px !important;
            min-height: 40px;
            font-size: 15px;
            font-family: "Product Sans", Sans-serif;
            background: #ffffff0d;
        }

        #formsubmit {
        background: linear-gradient(90deg,rgba(20, 184, 166, 1) 0%, rgba(59, 130, 246, 1) 100%);
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 10px;
        }

        #formsubmit:hover {
            opacity: 0.8;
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
            color: #FF5050;
            font-size: 12px;
            margin-top: 4px;
            display: none;
            animation: shake 0.82s cubic-bezier(.36, .07, .19, .97) both;
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            perspective: 1000px;
        }

        .wf-field-help-text {
            color: #d1d5db;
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
            .rowwww {flex-direction: column;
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
    <div class='wf-parent' style='background-color:transparent'>
        <div class='wf-wrapper' id='BiginWebToRecordFormDiv594187000001527929'>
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
                    <div class="rowwww">
                        <div class='wf-row field_two'>
                            <div class='wf-label'>First Name</div>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input name='First Name' maxlength='40' type='text' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)' />
                                </div>
                            </div>
                        </div>
                        <div class='wf-row field_one'>
                            <div class='wf-label'>Last Name</div>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input name='Last Name' maxlength='80' type='text' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)' />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rowwww">
                        <div class='wf-row field_one'>
                            <div class='wf-label'>Mobile</div>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input fvalidate='true' ftype='mobile' name='Mobile' maxlength='30' type='number' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)' />
                                </div>
                                <div class='wf-field-help-text wf-row-with-supplementary'>&#x2b; Country code &amp; Mobile
                                    Number
                                </div>
                            </div>
                        </div>
                        <div class='wf-row field_two'>
                            <div class='wf-label'>Email</div>
                            <div class='wf-field wf-field-mandatory'>
                                <div class='wf-field-inner'>
                                    <input fvalidate='true' ftype='email' name='Email' maxlength='100' type='text' value=''
                                        class='wf-field-item wf-field-input' oninput='removeError(this)' />
                                </div>
                                <div class='wf-field-help-text wf-row-with-supplementary'>This will help us to reach out
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class='wf-row countryy'>
                        <div class='wf-label'>Country</div>
                        <div class='wf-field'>
                            <div class='wf-field-inner'>
                                <input name='Mailing Country' maxlength='100' type='text' value=''
                                    class='wf-field-item wf-field-input' oninput='removeError(this)' />
                            </div>
                        </div>
                    </div>
                    <div class='wf-row describee_proj'>
                        <div class='wf-label'>Describe Your Project</div>
                        <div class='wf-field wf-field-mandatory'>
                            <div class='wf-field-inner'>
                                <textarea name='Description' maxlength='32000' type='text'
                                    class='wf-field-item wf-field-input' style='resize: none;'
                                    oninput='removeError(this)'></textarea>
                            </div>
                            <div class='wf-field-help-text wf-row-with-supplementary'>Give a brief idea about project.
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
                    	<div class='wf-row' data-ux-field-appearance='captcha'>  
                    <div class='wf-label'>Captcha</div>
                    <div class='wf-field'>
                        <div class='wf-field-inner'>
                            <input type='text' id='enterdigest594187000001527929' name='enterdigest' class='wf-field-item wf-field-input wform-field-item-captcha-input' onchange='removeError(this)'/>
                            <div class='wf-field-captcha-img-wrap'><img id='imgid' alt='captcha image' class='wf-field-captcha-img' src='https://bigin.zoho.in/crm/CaptchaServlet?formId=4a2cabdab2f470f296601ae3842ba77348a4375369a14f03457373ba4ccf7469275088d325bec42e5aaabb9fab07bf0b&grpid=9c7c7f27955bece09872d17bd6bbc07d163de0f1d2d6d7d4df2cdc05aaf04af0'/>
                            </div>
                        </div>
                        <div class='cP reload-captcha' onclick='reloadImg()'>
                            <span class='reload-img'>&#8635</span><span class='link'>Reload</span>
                        </div>
                    </div>
                </div>
                    <div class='wform-btn-wrap' data-ux-pos='left'>
                        <input id='formsubmit' type='submit' class='wf-btn' data-ux-btn-type='default'
                            value='Submit' />
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        var mndFileds = new Array('First\x20Name', 'Last\x20Name', 'Email', 'Mobile', 'Description');
        var fldLangVal = new Array('First Name', 'Last Name', 'Email', 'Mobile', 'Describe Your Project');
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
        function captchaError594187000001527929() {
 	 	var captchaTool = document.getElementById('enterdigest594187000001527929');
 	 	if(captchaTool != undefined && captchaTool.value == '')
 	 	{
 	 	 	setError(captchaTool, 'Captcha cannot be empty');
 	 	 	return false;
 	 	}
 	 	return true;
 	}
    function reloadImg() {
		if(document.getElementById('imgid').src.indexOf('&d') !== -1 ) {
  	  	  document.getElementById('imgid').src=document.getElementById('imgid').src.substring(0,document.getElementById('imgid').src.indexOf('&d'))+'&d'+new Date().getTime();
		}  else {
  	  	  document.getElementById('imgid').src = document.getElementById('imgid').src+'&d'+new Date().getTime();
		 } 
 	 }
 	function captchaError594187000001527929() {
 	 	var captchaTool = document.getElementById('enterdigest594187000001527929');
 	 	if(captchaTool != undefined && captchaTool.value == '')
 	 	{
 	 	 	setError(captchaTool, 'Captcha cannot be empty');
 	 	 	return false;
 	 	}
 	 	return true;
 	}
        function validateFields594187000001527929() {
            var isReturn = true;
            var form = document.forms['BiginWebToRecordForm594187000001527929'];
            var validateFld = form.querySelectorAll('[fvalidate=true]');
            var i;
            for (i = 0; i < validateFld.length; i++) {
                var validateFldVal = validateFld[i].value;
                if (validateFldVal !== '') {
                    var fLabel = validateFld[i].parentElement.parentElement.parentElement.getElementsByClassName('wf-label')[0].innerHTML;
                    switch (validateFld[i].getAttribute('ftype')) {
                        case 'email':
                            if (validateFldVal.match(/^([A-Za-z0-9-._%'+/]+@[A-Za-z0-9.-]+.[a-zA-Z]{2,22})$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                            break;
                        case 'number':
                            if (validateFldVal.match(/^[0-9]+$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                            break;
                        case 'double':
                            if (validateFldVal.match(/^[0-9]*(\.[0-9]{0,2})?$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                            break;
                        case 'mobile':
                            if (validateFldVal.match(/^[0-9a-zA-Z+.()\-;\s]+$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                            break;
                    }
                }
            }
            return isReturn;
        }

        function checkMandatory594187000001527929() {
		var isReturn = true;
		var isNotCaptcha = false;
		for(i=0;i<mndFileds.length;i++) {
		  var fieldObj=document.forms['BiginWebToRecordForm594187000001527929'][mndFileds[i]];
		  if(fieldObj) {
			if (((fieldObj.value).replace(/^\s+|\s+$/g, '')).length==0) {
				if(fieldObj.type =='file'){
					setError(fieldObj, 'Please select a file to upload.'); 
					isReturn = false;
				}
				else {
					setError(fieldObj, fldLangVal[i] + ' cannot be empty');
				isReturn= false;
				}
			}  else if(fieldObj.nodeName=='SELECT') {
				if(fieldObj.options[fieldObj.selectedIndex].value=='-None-') {
				setError(fieldObj, fldLangVal[i] +' cannot be none.');
				isReturn = false;
			   }
			} else if(fieldObj.type =='checkbox'){
 	 	 	 if(fieldObj.checked == false){
				setError(fieldObj, 'Please accept  '+fldLangVal[i]);
				isReturn= false;
				} 
			 }
		    }
		}
		if(!captchaError594187000001527929()){isReturn = false;}
		if(!validateFields594187000001527929()){isReturn = false;}
		if(!isReturn){
			var errEle = document.getElementsByClassName('wf-field-error');
			if(errEle && errEle.length >0){
				var inputEle = errEle[0].closest('.wf-field').getElementsByTagName('input');
				if(inputEle && inputEle.length == 0) {
					inputEle = errEle[0].closest('.wf-field').getElementsByTagName('select');
				}
				if(inputEle && inputEle.length > 0) {
					inputEle[0].focus();
				}
			}
		}else if(isNotCaptcha){
			document.getElementById('formsubmit').disabled = true;
		}
		return isReturn; 
		}


        document.getElementById('hidden594187000001527929Frame').addEventListener('load', function () {
            try {
                var doc = arguments[0].currentTarget.contentWindow.document;
                if (doc.body.childElementCount !== 0) {
                    arguments[0].currentTarget.style.display = 'block';
                    document.getElementById('BiginWebToRecordForm1000000105005').style.display = 'none';
                }
            } catch (error) {
                arguments[0].currentTarget.style.display = 'block';
                document.getElementById('BiginWebToRecordForm594187000001527929').style.display = 'none'
            }
        });
    </script>
    <script id='wf_script'
        src='https://bigin.zoho.in/crm/WebformScriptServlet?rid=dbd973f2336db6d2b63fa1dc79d22a401efc9314199d9568033ec616875439527ac9e99e0c3d729bcc4b0759c1a1c773gid14b5b4625bb1bffa7930e06bcd06233d6410eac45d600fc429466c486f87d5f9'></script>
    <?php
    return ob_get_clean();
}
add_shortcode('contact_us_form', 'contact_us_form');
?>