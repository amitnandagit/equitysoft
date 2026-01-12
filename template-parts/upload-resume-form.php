<?php 
function upload_resume_form(){
    ob_start();
  
    ?>
    <style>
  /* COMMON STYLES */

  .paoc-popup-btn:hover {
    background-color: rgb(20, 184, 166, 0.8);
  }
  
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
  }.link{
      color: #1980D8;
      cursor: pointer;
  }
  .cP{
      cursor: pointer;
  }.flex-center-v{
      display: flex;
      align-items: center;
  }
  /* COMMON STYLES */
  #elementDiv594187000001115259{
      display: grid;
    /* flex-direction: unset; */
    /* grid-template-columns: 33% 33% 33%; */
    grid-gap: 10px;
    grid-template-columns: 50% 50%;
  }
  @media only screen and (max-width: 768px){
      #elementDiv594187000001115259{
        /* grid-template-columns: 100% !important; */
        display: block !important;
      }
      .wform-file-upload-input-label {
	background-color: rgb(255, 255, 255, 0.5);
	color: #212129;
	border-color: #d3dbe3;
	border: 1px solid #d3dbe3;
	border-radius: 4px;
	padding: 10px !important;
	font-size: 16px !important;
	right: 1rem;
	transform: translateY(-50%);
	top: 50%;
	position: absolute;
}
  }
  .wf-field-item.wf-field-input {
      border-radius: 10px;
      height: 45px;
      border-color: rgb(255, 255, 255, 0.1);
  }
  .wf-field-item.wf-field-dropdown {
      border-radius: 10px;
      height: 45px;
      border-color: rgb(255, 255, 255, 0.1);
  }
  .career_sbt_btn{
      grid-column-end: span 2;
  }
  .wf-form-component {
      padding: 0px 40px 60px;
  }
  .wf-form-paid {
      padding-bottom: 45px;
  }
  .wf-parent {
      padding: 30px 0;
      height: 100%;
      box-sizing: border-box;
      overflow: auto;
      background-repeat: no-repeat;
      background-size: 100% 100%;}
  .wf-wrapper * {
      box-sizing: border-box;
  }
  .wf-wrapper {
      width: 100%;
      border-radius: 10px;
      margin: auto;
      border: none;
      color: #222;
      /* box-shadow: 0px 0px 2px 0 #00000033; */
  }
  .iframe-container{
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
  .wf-header {
      font-size: 22px;
      padding-bottom: 35px;
      font-weight: bold;
      word-break: break-word;
      color: #fff;
  }
  .wf-sec-wrap{
      margin-bottom: 40px;
  }
  .wf-sec-wrap:first-child .wf-sec-head{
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
  .wf-row-with-supplementary{
      margin-bottom: 10px;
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
      border: 1px solid #2dd4bf;
  }
  .wf-field-dropdown .wf-field-input:focus{
      border: none;  /* multipicklist search */
  }.wf-input-focus.wf-field::after {
      opacity: 1;
  }
  .wf-input-focus.wf-field::after,
  .wf-field-error-active.wf-field .wf-field-error {
      display: block;
  }
  .wf-field-error-active.wf-field .wf-field-input,.wf-field-error-active.wf-field .wf-field-dropdown {
      border: 1px solid #FD6B6D;
      box-shadow: 0 0 1px 1px #F4A2A2;
  }
  .wf-field-mandatory .wf-field-inner::before {
      content: '';
      position: absolute;
      left: 0px;
      background-color: #ff6a6a;
      width: 0px;
      height: 100%;
      border-top-left-radius: 4px;
      border-bottom-left-radius: 4px;
      z-index: 2;
      top: 0;
      bottom: 0;
  }
  .wf-field-mandatory .wf-field-inner.no-results-elem::before{ 
      height: 98%;
  }
  .wf-field-input,
  .wf-field-dropdown {
      width: 100%;
      border: 1px solid rgb(255, 255, 255, 0.1);
      border-radius: 4px;
      padding: 10px 15px;
      min-height: 38px;
      font-size: 15px;
      font-family: inherit;
  }
  select:not([data-wform-field='select-multiple']) {
      -webkit-appearance: none;
      -moz-appearance: none;
      background: transparent;
      background-image: url(\"data:image/svg+xml;utf8,<svg fill='black' height='34' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>\");
      background-repeat: no-repeat;
      background-position-x: 99%;
      background-color: rgb(255, 255, 255, 0.05);
      min-width: 70px;
  }
  input,
  select {
      background-color: rgb(255, 255, 255, 0.05);
  }
  textarea {
    background-color: rgb(255, 255, 255, 0.05);
  }

  input::placeholder{
    color: #9ca3af;
  }

  select, input, textarea{
     color: #d1d5db;
  }

  #formsubmit {
    background: linear-gradient(90deg,rgba(20, 184, 166, 1) 0%, rgba(59, 130, 246, 1) 100%);
  }

  select > option {
     background-color: #0f172ae6;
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
      color: #515159;
      font-size: 12px;
      margin-top: 5px;
      }
  .wf-field-help-text-link{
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
      color: #d1d5db;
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
  input[type='file']::file-selector-button, input[type='file']::-webkit-file-upload-button{
   opacity: 0; 
   width: 0;
   height: 28px;
  }.wf-row[data-ux-field-appearance='captcha'] .wf-field{
      display: flex;
      align-items: center;
  }
  .wform-field-item-captcha-input{
      border-top-right-radius: 0;
      border-bottom-right-radius: 0;
  }
  .wf-field-captcha-img-wrap {
      border: 1px solid #BDC8D3;
      border-radius: 10px;
      /* border-left: 0; */
      /* border-top-left-radius: 0; */
      /* border-bottom-left-radius: 0; */
      height: 45px;
      overflow: hidden;
      min-width: 120px;
      margin-left: 5px;
  }
  .wf-field-captcha-img-wrap img{
      height: 45px !important;
    width: 180px;
  }
  .wf-field-captcha-img{
      height: 38px;
      width: 100%;
  }
  .reload-img{
      font-size: 23px;
      color: #4B5569;
      margin-right: 5px;
  }
  .reload-captcha{
      margin-left: 10px;
      user-select: none
  }
  .wf-btn {
      padding: 10px 20px;
      border-radius: 4px;
      font-size: 15px;
      cursor: pointer;
      font-weight: bold;
      font-family: inherit;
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
      margin-top: 40px;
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
      font-family: sans-serif;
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
  .wf-form-component[data-ux-form-alignment='top'] .wf-label{
      padding-top:0;
  }
  .wf-form-component[data-ux-form-alignment='top'] .reload-captcha{
      text-align: right;
  }

  .wf-row[data-ux-field-appearance='captcha'] .wf-field.wf-field-error-active{
      flex-wrap: wrap;
  }
  .wf-row[data-ux-field-appearance='captcha'] .wf-field-error{
      flex-basis: 100%;
      width:100%;
  }
  /* ==================== *** Form Alignment ends *** ==================== */
  
  /* ==================== *** css animations *** ==================== */
  @keyframes shake {
      10%,90% {transform: translate3d(-1px, 0, 0);}
      20%,80% {transform: translate3d(2px, 0, 0);}
      30%,50%,70% {transform: translate3d(-4px, 0, 0);}
      40%,60% {transform: translate3d(4px, 0, 0);}
  }
  /* ==================== *** css animations ends *** ==================== */
  
  /* ==================== *** Mediaquery *** ==================== */
  @media screen and (max-width: 1024px) {
      .wf-wrapper {
      max-width: 700px;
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
  .wf-parent {
      padding: 20px 0;
  }
  .wf-wrapper {
      width: calc(100% - 40px) !Important;
      border: 0;
  }
  .wf-form-component {
      padding: 20px;
      padding-bottom:60px;
  }
  .wf-field input[type=text],
  .wf-field select,
  .wf-field textarea {
      width: 100% !important;
  }
  .wf-label:empty {
      display: none;
  }
  .wf-row[data-ux-field-appearance='date-time'] .wf-field-inner{
      flex-direction: column;
  }
  .wf-row[data-ux-field-appearance='date-time'] .wf-time-field-wrapper{
      margin-top: 10px;
  }
  .wf-row[data-ux-field-appearance='date-time'] .wf-field-item:first-child{
      margin-left: 0;
  }
  .wf-row[data-ux-field-appearance='date-time'] .wf-field-item{
      flex: 1;
  }
  .wf-row[data-ux-field-appearance='captcha'] .wf-field{
      flex-direction: column;
  }
  .wf-row[data-ux-field-appearance='captcha'] .reload-captcha{
      margin-left: auto;
  }
  .wf-row[data-ux-field-appearance='captcha'] .wf-field-inner{
      width: 100%;
  }

  }

    .paoc-cb-popup-body {
  background-color: rgb(19, 78, 74);
  }
  /* ==================== *** Mediaquery ends *** ==================== */
  </style>
  <iframe id='hidden594187000001115259Frame' name='hidden594187000001115259Frame' style='display: none;' class='iframe-container'></iframe><div class='wf-parent'>
      <div class='wf-wrapper' id='BiginWebToRecordFormDiv594187000001115259'>
      <meta name='viewport' content='width=device-width, initial-scale=1.0'>
      <META HTTP-EQUIV='content-type' CONTENT='text/html;charset=UTF-8'>
      <form id='BiginWebToRecordForm594187000001115259' name='BiginWebToRecordForm594187000001115259' class='wf-form-component career_page_form' data-ux-form-alignment='top' style='font-family: "Product Sans", Sans-serif;position: relative;font-size:15px;' method='POST' enctype='multipart/form-data' target='hidden594187000001115259Frame' onSubmit='javascript:document.charset="UTF-8"; return validateForm594187000001115259()' accept-charset='UTF-8'>
  <!-- Do not remove this code. -->
       <input type='text' style='display:none;' name='xnQsjsdp' value='d696574f757281d6072cf63c60665da1475cba065a584ea434a05cddc09fdb7e'/>
       <input type='hidden' name='zc_gad' id='zc_gad' value=''/>
       <input type='text' style='display:none;' name='xmIwtLD' value='b4e13e742b20637852537433f719223673ca2df5d1c5a058eb86b07e811428fc53496becce03810bb336fd36c2ddaca9'/>
       <input type='text' style='display:none;' name='actionType' value='UG90ZW50aWFscw=='/>
       <input type='hidden' name='rmsg' id='rmsg' value='true'/>
       <input type='text' style='display:none;' name='returnURL' value='null' />
       <div class='wf-header'>Equitysoft Technologies Pvt Ltd Career Inquiry</div>
       <div id='elementDiv594187000001115259' class='wf-form-wrapper'>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Candidate Name</div>
                 <div class='wf-field wf-field-mandatory'>
                      <div class='wf-field-inner'>
                      <input name='Potential Name' maxlength='120' type='text' value='' placeholder="Your full name" class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Position</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <select name='POTENTIALCF11' class='wf-field-item wf-field-dropdown' data-wform-field='select' onchange='removeError(this);'>
                           <option value='Select position'>Select Position-</option>
                           <option value='Node&#x20;JS&#x20;Developer&#x2f;Backend'>Node JS Developer&#x2f;Backend</option>
                           <option value='React&#x20;Developer'>React Developer</option>
                           <option value='Web&#x20;Designer'>Web Designer</option>
                           <option value='Flutter&#x20;Developer'>Flutter Developer</option>
                           <option value='SEO&#x2f;&#x20;Content&#x20;Writing'>SEO&#x2f; Content Writing</option>
                           <option value='BDE'>BDE</option>
                           <option value='UI&#x2f;UX&#x20;Designer'>UI&#x2f;UX Designer</option>
                           <option value='QA'>QA</option>
                           <option value='Business&#x20;Analyst'>Business Analyst</option>
                           <option value='Other'>Other</option>
                           <option value='WordPress'>WordPress</option>
                           <option value='Project&#x20;Manager'>Project Manager</option>
                           <option value='PHP&#x20;Developer'>PHP Developer</option>
						   <option value='AI&#x2f;ML&#x20;Developer'>AI&#x2f;ML Developer</option>
                      </select>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Email</div>
                 <div class='wf-field wf-field-mandatory'>
                      <div class='wf-field-inner'>
                      <input fvalidate='true' ftype='email' placeholder="Enter your email" name='POTENTIALCF14' maxlength='100' type='text' value='' class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Phone</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <input fvalidate='true' ftype='mobile' placeholder="Enter your phone number" name='POTENTIALCF7' maxlength='20' type='text' value='' class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Your Experience</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <textarea name='POTENTIALCF12' maxlength='2000' placeholder="Enter your total IT Experience" type='text' class='wf-field-item wf-field-input' style='resize: none;' oninput='removeError(this)'></textarea>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Current Salary</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <input fvalidate='true' ftype='number' placeholder="Enter current salary" name='POTENTIALCF53' maxlength='9' type='text' value='' class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Expected Salary</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <input name='POTENTIALCF15' maxlength='255' placeholder="Enter your expected salary" type='text' value='' class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Message</div>
                 <div class='wf-field wf-field-mandatory'>
                      <div class='wf-field-inner'>
                      <textarea name='POTENTIALCF13' maxlength='2000' placeholder="Write your message" type='text' class='wf-field-item wf-field-input' style='resize: none;' oninput='removeError(this)'></textarea>
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll'>  
                 <div class='wf-label'>Upload Your CV</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                           <label for='theFile' style="display: none;" class='wform-file-upload-input-label cP'>Browse</label>
                           <input type='file' name='theFile' id='theFile' class='wf-field-item wf-field-input wform-field-item-upload-input' onchange='removeError(this)'/>
                      </div>
                      <div class='wf-field-help-text wf-row-with-supplementary' style="color: #d1d5db;">Please upload your Latest CV&#x2f;Resume 
  supported format PDF, docx
                      </div>
                 </div>
            </div>
            <div class='wf-row custom_coll' data-ux-field-appearance='captcha'>  
                 <div class='wf-label'>Captcha</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                           <input type='text' id='enterdigest594187000001115259' name='enterdigest' class='wf-field-item wf-field-input wform-field-item-captcha-input' onchange='removeError(this)'/>
                           <div class='wf-field-captcha-img-wrap'><img id='imgid' alt='captcha image' class='wf-field-captcha-img' src='https://bigin.zoho.in/crm/CaptchaServlet?formId=b4e13e742b20637852537433f719223673ca2df5d1c5a058eb86b07e811428fc53496becce03810bb336fd36c2ddaca9&grpid=d696574f757281d6072cf63c60665da1475cba065a584ea434a05cddc09fdb7e'/>
                           </div>
                      </div>
                      <div class='cP reload-captcha' onclick='reloadImg()'>
                           <span class='reload-img'>&#8635</span><span class='link'>Reload</span>
                      </div>
                 </div>
            </div>
            <div class='wf-row' style='display:none;';>  
                 <div class='wf-label'>Sub-Pipeline</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <select name='Pipeline' class='wf-field-item wf-field-dropdown' data-wform-field='select' onchange='removeError(this);'>
                           <option selected value='Recruitment&#x20;Pipeline&#x20;Standard'>Recruitment Pipeline Standard</option>
                      </select>
                      </div>
                 </div>
            </div>
            <div class='wf-row' style='display:none;';>  
                 <div class='wf-label'>Stage</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <select name='Stage' class='wf-field-item wf-field-dropdown' data-wform-field='select' onchange='removeError(this);'>
                           <option value='Qualification'>Qualification</option>
                           <option value='Needs&#x20;Analysis'>Needs Analysis</option>
                           <option value='Proposal&#x2f;Price&#x20;Quote'>Proposal&#x2f;Price Quote</option>
                           <option value='Negotiation&#x2f;Review'>Negotiation&#x2f;Review</option>
                           <option value='Closed&#x20;Won'>Closed Won</option>
                           <option value='Closed&#x20;Lost'>Closed Lost</option>
                           <option value='Completed&#x20;Project'>Completed Project</option>
                           <option value='Ongoing&#x20;Project'>Ongoing Project</option>
                           <option value='OnHold'>OnHold</option>
                           <option value='Rejected'>Rejected</option>
                           <option value='Shortlisted'>Shortlisted</option>
                           <option selected value='Screening'>Screening</option>
                           <option value='Technical&#x20;Interview&#x20;1'>Technical Interview 1</option>
                           <option value='Practical&#x20;Round&#x20;2'>Practical Round 2</option>
                           <option value='Technical&#x20;Interview&#x20;3'>Technical Interview 3</option>
                           <option value='HR&#x20;Round'>HR Round</option>
                           <option value='Hired'>Hired</option>
                           <option value='Not&#x20;Qualify'>Not Qualify</option>
                      </select>
                      </div>
                 </div>
            </div>
            <div class='wf-row' style='display:none;';>  
                 <div class='wf-label'>Platform Refreance</div>
                 <div class='wf-field'>
                      <div class='wf-field-inner'>
                      <input name='POTENTIALCF1' maxlength='255' type='text' value='Online Form' class='wf-field-item wf-field-input' oninput='removeError(this)'/>
                      </div>
                 </div>
            </div>
            <div class='wform-btn-wrap career_sbt_btn' data-ux-pos='left'>
                 <input id='formsubmit' type='submit' class='wf-btn' data-ux-btn-type='primary' style='color: #fff; border: 0px solid; width: 200px; border-radius:30px;' value='Submit'/>
            </div>
      </div>
      </form>
      </div>
  </div>
  <script>
         // Only Candidate Name, Email, Message are mandatory
        var mndFileds = new Array('Potential\x20Name', 'POTENTIALCF14', 'POTENTIALCF13');
        var fldLangVal = new Array('Candidate Name', 'Email', 'Message');

        var wfInnerWidth = window.innerWidth;
        if(wfInnerWidth <= 768){
             document.forms['BiginWebToRecordForm594187000001115259'].setAttribute('data-ux-form-alignment', 'top');
        }
          var name='';
          var email='';
       function removeError(fieldObj) {
            var parentElement = fieldObj.closest('.wf-field'),
                 childEle = parentElement.getElementsByClassName('wf-field-error')[0];
            if(childEle) {
                 parentElement.classList.remove('wf-field-error-active');
                 parentElement.removeChild(parentElement.getElementsByClassName('wf-field-error')[0]);
                 parentElement.parentElement.classList.remove('wf-row-with-supplementary');
            }
       }
       function setError(fieldObj, label) {
            var parentElement = fieldObj.closest('.wf-field'),
                childEle = parentElement.getElementsByClassName('wf-field-error')[0];
            if(!childEle) {
                 var spanEle = document.createElement('SPAN');
                 spanEle.setAttribute('class', 'wf-field-error wf-row-with-supplementary');
                 spanEle.innerHTML = label;
                 parentElement.append(spanEle);
                 parentElement.classList.add('wf-field-error-active');
                 parentElement.parentElement.classList.add('wf-row-with-supplementary');
            }
       }
       function validateFields594187000001115259() {
            var isReturn = true;
            var form = document.forms['BiginWebToRecordForm594187000001115259'];
            var validateFld = form.querySelectorAll('[fvalidate=true]');
            var i;
            for (i = 0; i < validateFld.length; i++)
            {
                 var validateFldVal = validateFld[i].value;
                 if(validateFldVal !== '') {
                      var fLabel = validateFld[i].parentElement.parentElement.parentElement.getElementsByClassName('wf-label')[0].innerHTML;
                      switch(validateFld[i].getAttribute('ftype')) {
                      case 'email':
                           if(validateFldVal.match(/^([A-Za-z0-9-._%'+/]+@[A-Za-z0-9.-]+.[a-zA-Z]{2,22})$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                           }
                           break;
                      case 'number':
                           if(validateFldVal.match(/^[0-9]+$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                           break;
                      case 'double':
                           if(validateFldVal.match(/^[0-9]*(\.[0-9]{0,2})?$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                           break;
                      case 'mobile':
                            if(validateFldVal.match(/^[0-9a-zA-Z+.()\-;\s]+$/) === null) {
                                setError(validateFld[i], 'Enter valid ' + fLabel);
                                isReturn = false;
                            }
                           break;
                       }
                 }
            }
            return isReturn;
       }
  
    /* Do not remove this code. */
         function reloadImg() {
          if(document.getElementById('imgid').src.indexOf('&d') !== -1 ) {
                document.getElementById('imgid').src=document.getElementById('imgid').src.substring(0,document.getElementById('imgid').src.indexOf('&d'))+'&d'+new Date().getTime();
          }  else {
                document.getElementById('imgid').src = document.getElementById('imgid').src+'&d'+new Date().getTime();
           } 
        }
       function captchaError594187000001115259() {
            var captchaTool = document.getElementById('enterdigest594187000001115259');
            if(captchaTool != undefined && captchaTool.value == '')
            {
                 setError(captchaTool, 'Captcha cannot be empty');
                 return false;
            }
            return true;
       }
       function receiveMessage(event) {
            if(event.data === 'checkCaptchaError') {
                 setTimeout(function() {
                      document.getElementById('BiginWebToRecordForm594187000001115259').style.display = 'block';
                      document.getElementById('hidden594187000001115259Frame').style.display = 'none';
                 },200);
            }
       }
       window.addEventListener('message', receiveMessage);
  
  
          function checkMandatory594187000001115259() {
          var isReturn = true;
          var isNotCaptcha = false;
          for(i=0;i<mndFileds.length;i++) {
            var fieldObj=document.forms['BiginWebToRecordForm594187000001115259'][mndFileds[i]];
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
          if(!captchaError594187000001115259()){isReturn = false;}
          if(!validateFileUpload594187000001115259()){isReturn = false;}
          if(!validateFields594187000001115259()){isReturn = false;}
          if(!isReturn){
              var errEle = document.getElementsByClassName('wf-field-error');
              if(errEle && errEle.length >0){
                  var inputEle = errEle[0].parentElement.getElementsByTagName('input');
                  if(inputEle && inputEle.length == 0) {
                      inputEle = errEle[0].parentElement.getElementsByTagName('select');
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
  
         function validateFileUpload594187000001115259(){
           var uploadedFiles = document.getElementById('theFile'); 
           var totalFileSize =0; 
           if(uploadedFiles.files.length >3){ 
               setError(uploadedFiles, 'You can upload a maximum of three files at a time.'); 
               return false; 
           } 
           if ('files' in uploadedFiles) { 
               if (uploadedFiles.files.length != 0) { 
                   for (var i = 0; i < uploadedFiles.files.length; i++) { 
                       var file = uploadedFiles.files[i]; 
                       if ('size' in file) { 
                           totalFileSize = totalFileSize + file.size; 
                       } 
                   } 
                   if(totalFileSize > 20971520){ 
                       setError(uploadedFiles, 'Total file(s) size should not exceed 20MB.'); 
                       return false; 
                   } 
               } 
           } 
       return true; 
       }
          document.getElementById('hidden594187000001115259Frame').addEventListener('load', function () {
              try {
                  var doc = arguments[0].currentTarget.contentWindow.document;
                  if(doc.body.childElementCount !== 0) {
                      arguments[0].currentTarget.style.display = 'block';
                      document.getElementById('BiginWebToRecordForm1000000105005').style.display = 'none';
                  }
              } catch (error) {
                  arguments[0].currentTarget.style.display = 'block';
                  document.getElementById('BiginWebToRecordForm594187000001115259').style.display = 'none'
              }
          });
  </script>
        <script id='wf_script' src='https://bigin.zoho.in/crm/WebformScriptServlet?rid=b4e13e742b20637852537433f719223673ca2df5d1c5a058eb86b07e811428fc53496becce03810bb336fd36c2ddaca9gidd696574f757281d6072cf63c60665da1475cba065a584ea434a05cddc09fdb7e'></script>
    <?php
      return ob_get_clean();
  }
  add_shortcode('upload_resume_form','upload_resume_form');
?>