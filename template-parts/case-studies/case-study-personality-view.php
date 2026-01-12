<?php
/**
 * Template Name: Personality View
 */
//get_header();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Case Study Personality View</title>
    <!-- <link rel="stylesheet" href="introsection.css" />
    <link rel="stylesheet" href="projectoverview.css" />
    <link rel="stylesheet" href="projectfeature.css" />
    <link rel="stylesheet" href="displaymobiles.css" />
    <link rel="stylesheet" href="problemstatment.css" />
    <link rel="stylesheet" href="dawonloadAppsection.css" />
    <link rel="stylesheet" href="DesignSysytem.css" />
    <link rel="stylesheet" href="synopsissection.css" />
    <link rel="stylesheet" href="TestimonialsSection.css" />
    <link rel="stylesheet" href="CompanyAdd.css" />
    <link rel="stylesheet" href="Animations.css" /> -->
    <!-- -------- Fonts ----------- -->
   <link rel="icon" href="https://equitysofttechnologies.com/wp-content/uploads/2025/02/cropped-Equitysoft-site-icon-1-32x32.png" sizes="32x32" alt="equitysoft-favicon" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Red+Rose:wght@300..700&display=swap"
      rel="stylesheet"
    />
    <style>
      /* ------ Common Parts ---------- */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins";
      }
      .titleContainer {
        width: 90%;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 10px;
        font-family: "Red Rose";
        margin-bottom: 2rem;
      }
      .titletext {
        font-size: 3rem;
        font-weight: 700;
        letter-spacing: 2px;
        line-height: 45px;
        font-family: "Red Rose";
      }
      .titleContainer > img {
        width: 440px;
      }

      @media only screen and (max-width: 720px) {
        .titleContainer {
          text-align: center;
          display: flex;
          flex-direction: column;
          justify-content: center;
          align-items: center;
          gap: 10px;
        }
        .titletext {
          font-size: 2rem;
          font-weight: 700;
          letter-spacing: 2px;
        }
        .titleContainer > img {
          width: 70%;
          margin: auto;
          margin-top: -20px;
        }
      }

      /* ---------- Animations css -------------- */
      /* ------- Custom Animations ------------ */

      /* ----- Intro section ------- */
      .introsection {
        background: linear-gradient(107.31deg, #27837e 0%, #75d5cc 98.65%);
        background-size: 400% 400%;
        animation: gradient 5s ease infinite;
        min-height: 100vh;
        box-sizing: border-box;
      }

      .projct-feature-section {
        background-image: linear-gradient(
          107.31deg,
          #c5e9e5 0%,
          #70b6b1 51.97%,
          #27837e 98.65%
        );
        animation: gradient 5s ease infinite;
        background-size: 400% 400%;
      }
      .statmentsection {
        background-image: linear-gradient(
          74.04deg,
          #27837e -13.4%,
          #70afab 39.2%,
          #b2d8d4 103.42%
        );
        animation: gradient 5s ease infinite;
        background-size: 400% 400%;
      }
      .dawonloadappsection {
        background-image: linear-gradient(
          107.31deg,
          #c5e9e5 0%,
          #70b6b1 51.97%,
          #27837e 98.65%
        );
        background-size: 100% 100%;
      }
      .SynopsisSection {
        background-image: linear-gradient(0deg, #8dc2be, #8dc2be),
          linear-gradient(
            74.3deg,
            #27837e -13.41%,
            #70afab 26.64%,
            #b2d8d4 98.1%
          );
        animation: gradient 5s ease infinite;
        background-size: 400% 400%;
      }

      @keyframes gradient {
        0% {
          background-position: 0% 50%;
        }
        50% {
          background-position: 100% 50%;
        }
        100% {
          background-position: 0% 50%;
        }
      }
      /* 
.countercontent .counter:nth-child(1) {
  color: transparent;
  -webkit-text-stroke: 1px #ffffff;
}
.countercontent .counter:nth-child(2) {
  color: #000;
  animation: animate 2s ease-in-out infinite;
}
@keyframes animate {
  0%,
  100% {
    clip-path: polygon(
      0% 100%,
      10% 20%,
      20% 50%,
      30% 40%,
      40% 50%,
      50% 60%,
      60% 50%,
      70% 40%,
      80% 50%,
      90% 60%,
      100% 50%,
      100% 100%,
      0% 100%
    );
  }
  50% {
    clip-path: polygon(
      0% 50%,
      10% 40%,
      20% 50%,
      30% 60%,
      40% 50%,
      50% 40%,
      60% 50%,
      70% 60%,
      80% 50%,
      90% 40%,
      100% 50%,
      100% 100%,
      0% 100%
    );
  }
} */

      .casestudytitle {
        width: 0px;
        animation: reveal 1s forwards, slidein 2s forwards,
          glow 2s infinite alternate;
      }
      @keyframes slidein {
        0% {
          margin-left: -240px;
        }
        100% {
          margin-left: 0;
        }
      }

      @keyframes reveal {
        0% {
          opacity: 0;
          width: 0px;
        }
        20% {
          opacity: 0;
          width: 0px;
        }
        30% {
          opacity: 0.1;
          width: 155px;
        }
        100% {
          opacity: 1.5;
          width: 555px;
        }
      }

      @keyframes glow {
        from {
          text-shadow: 0px 0px 0px #fff, 0px 0px 2px #000000;
        }
        to {
          text-shadow: 0px 0px 0px #fff, 0px 0px 8px #000000;
        }
      }
      /* ------ Moving Border Animation ------ */
      .introicons {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
      }
      .introicons .inner {
        position: relative;
        z-index: 1;
        width: 100%;
      }
      @keyframes rotatemyborder {
        from {
          transform: rotate(0);
        }
        to {
          transform: rotate(360deg);
        }
      }

      .introicons .inner {
        margin: 2px;
      }
      .introicons::before {
        content: "";
        display: block;
        background: linear-gradient(
          90deg,
          rgba(240, 232, 232, 0) 0%,
          rgba(254, 254, 254, 0.75) 50%,
          rgba(255, 255, 255, 0) 100%
        );
        height: 300px;
        width: 100px;
        transform: translate(0);
        position: absolute;
        animation: rotatemyborder 5s linear forwards infinite;
        z-index: 0;
        top: 50%;
        transform-origin: top center;
      }

      /* ------ Rotate Skeleton ---------- */

      .skeletoncontainer {
        animation: rotate 8s linear infinite;
      }

      @keyframes rotate {
        from {
          transform: rotate(0deg);
        }
        to {
          transform: rotate(360deg);
        }
      }

      .zoomInOutanimate {
        animation: zoomInOut 1s ease-in-out infinite alternate;
      }

      @keyframes zoomInOut {
        0% {
          transform: scale(1);
        }
        100% {
          transform: scale(1.02);
        }
      }

      /* - - ---- Move card rotate animation ------------- */

      .animaterotatemycard {
        animation: rotatemyCard 2s linear infinite alternate; /* Changed timing function to linear */
      }
      @keyframes rotatemyCard {
        0% {
          transform: rotateZ(0deg);
        }

        50% {
          transform: rotateZ(5deg);
        }

        100% {
          transform: rotateZ(0deg);
        }
      }
      /* .zoomcontrolOut {
  animation: zoomcontrolOut 1s ease-in-out infinite alternate;
}

@keyframes zoomcontrolOut {
  0% {
    transform: scale(1);
  }
  100% {
    transform: scale(0.85);
  }
} */
      /* floating Comments  */
      @keyframes floating {
        0% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-15px);
        }
        100% {
          transform: translateY(0);
        }
      }

      .floating {
        animation: floating 2s ease-in-out infinite;
      }
      .circles {
        height: 30vh;
        position: relative;
        width: 30vh;
        > div {
          animation: growAndFade 2s infinite ease-out;
          background-color: rgba(69, 132, 128, 1);
          border-radius: 50%;
          height: 100%;
          opacity: 1;
          position: absolute;
          width: 100%;
          z-index: 55;
        }
      }
      .reppleBox {
        position: absolute;
        top: 25px;
        left: 41.1%;
      }
      @media only screen and (max-width: 500px) {
        .circles {
          height: 20vh;
          position: relative;
          width: 20vh;
          > div {
            animation: growAndFade 2s infinite ease-out;
            background-color: rgba(69, 132, 128, 1);
            border-radius: 50%;
            height: 100%;
            opacity: 1;
            position: absolute;
            width: 100%;
            z-index: 55;
          }
        }
        .reppleBox {
          position: absolute;
          top: 5px;
          left: 25%;
        }
      }
      @keyframes growAndFade {
        0% {
          opacity: 0.95;
          transform: scale(0);
        }
        100% {
          opacity: 0;
          transform: scale(1);
        }
      }

      .Animatemycircles {
        height: 40vmin;
        position: relative;
        width: 40vmin;
        > div {
          animation: growAndFadeforlogo 2s infinite ease-out;
          background-color: rgba(69, 132, 128, 1);
          border-radius: 50%;
          height: 100%;
          opacity: 1;
          position: absolute;
          width: 100%;
          z-index: 55;
        }
      }

      @keyframes growAndFadeforlogo {
        0% {
          opacity: 0.08;
          transform: scale(0);
        }
        100% {
          opacity: 0;
          transform: scale(1);
        }
      }

      /* ---------------- Intro section ---------------- */
      .introsection {
        position: relative;
      }
      .introsection .badgesContainer {
        /* position: absolute; */
        z-index: 478;
      }
      .introsection .badgesContainer .intro-badge1 {
        position: absolute;
        top: 10vh;
        width: 120px;
        height: 100px;
      }
      .introsection .badgesContainer .intro-badge2 {
        position: absolute;
        top: 10vh;
        width: 120px;
        height: 100px;
        right: 20vw;
      }
      .introsection .badgesContainer .intro-badge3 {
        position: absolute;
        bottom: 10vh;
        width: 120px;
        height: 100px;
        left: 0vw;
      }
      .introsection .badgesContainer .intro-badge4 {
        position: absolute;
        bottom: 15vh;
        width: 120px;
        height: 100px;
        left: 50vw;
      }
      .introsection .introbox {
        display: flex;
        position: absolute;
        top: 0;
        width: 100%;
        height: 100%;
        justify-content: space-between;
        overflow: hidden;
      }
      .introsection .introbox .introleftbox {
        display: flex;
        gap: 2rem;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 50%;
      }
      .introsection .introbox .introleftbox .introDescBox {
        text-align: center;
      }

      .introsection .introbox .introleftbox .introDescBox > h3 {
        font-size: 2.4rem;
        font-weight: 600;
        letter-spacing: 2px;
        line-height: 48px;
      }
      .introsection .introbox .introleftbox .contentbox .casestudytitle {
        font-family: "Poppins";
        font-size: 3rem;
        font-weight: 275;
        line-height: 27px;
        letter-spacing: 1px;
        color: #fff;
      }
      .introsection .introbox .introleftbox .contentbox .casestudysubtitle {
        font-family: "Poppins";
        font-size: 1.2rem;
        font-weight: 275;
        color: #fff;
        margin-top: 20px;
      }
      .introsection .introbox .introleftbox .introicons .inner {
        gap: 20px;
        background: linear-gradient(93.61deg, #1a7d78 0.71%, #52a8a1 98.34%);
        display: flex;
        padding: 15px 25px;
        border-radius: 18px;
        z-index: 40;
      }
      .introsection .introbox .introleftbox .introicons .inner .introiconbox {
        width: 50px;
        height: 50px;
      }
      .introsection .introbox .introrightbox {
        width: 50%;
        display: flex;
        justify-content: flex-end;
        height: 100vh;
      }
      .introsection .introbox .introrightbox .mobileframebox {
        width: 40vw;
        position: absolute;
        bottom: -10px;
      }
      @media only screen and (max-width: 720px) {
        .introsection .badgesContainer .intro-badge1 {
          position: absolute;
          top: 10vh;
          width: 100px;
          height: 80px;
        }
        .introsection .badgesContainer .intro-badge2 {
          position: absolute;
          top: 40vh;
          width: 100px;
          height: 80px;
          right: 0vw;
        }
        .introsection .badgesContainer .intro-badge3 {
          position: absolute;
          bottom: 35vh;
          width: 100px;
          height: 80px;
          left: 0vw;
        }
        .introsection .badgesContainer .intro-badge4 {
          position: absolute;
          bottom: 25vh;
          width: 100px;
          height: 80px;
          left: 75vw;
        }
        .introsection {
          height: 100vh;
          overflow: hidden !important;
        }
        .introsection .introbox {
          justify-content: space-between;
          overflow: hidden;
          flex-direction: column;
          height: 100%;
        }
        .introsection .introbox .introleftbox {
          height: 100%;
          width: 100%;
        }
        .introsection .introbox .introleftbox .introDescBox > h3 {
          font-size: 1rem;
          line-height: 28px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudytitle {
          font-size: 2rem;
          font-weight: 275;
          line-height: 17px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudysubtitle {
          font-size: 1rem;
          line-height: 13.22px;
        }
        .introsection .introbox .introleftbox .introicons .inner .introiconbox {
          width: 30px;
          height: 30px;
        }

        .introsection .introbox .introrightbox {
          width: 90%;
          overflow: hidden;
          align-items: end;
          justify-content: center;
          margin: auto;
          box-sizing: border-box;
        }

        .introsection .introbox .introrightbox .mobileframebox {
          width: 80vw;
          position: relative;
          overflow: hidden;
        }
      }

      @media screen and (min-width: 500px) and (max-width: 800px) {
        /* ----------- Intro section ---------- */
        .introsection {
          overflow: hidden !important;
        }
        .introsection .introbox {
          justify-content: space-between;
          overflow: hidden;
          flex-direction: column;
        }
        .introsection .introbox .introleftbox {
          width: 100%;
        }
        .introsection .introbox .introleftbox .introDescBox > h3 {
          font-size: 1.5rem;
          line-height: 38px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudytitle {
          font-size: 2.5rem;
          font-weight: 275;
          line-height: 17px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudysubtitle {
          font-size: 1.2rem;
          line-height: 13.22px;
        }
        .introsection .introbox .introleftbox .introicons .inner .introiconbox {
          width: 30px;
          height: 30px;
        }
        .introsection .introbox .introrightbox {
          width: 100%;
          overflow: hidden;
          justify-content: center;
        }
        .introsection .introbox .introrightbox .mobileframebox {
          width: 50vw;
          position: absolute;
          overflow: hidden;
        }
      }

      @media screen and (min-width: 800px) and (max-width: 1023px) {
        .introsection {
          overflow: hidden !important;
        }

        .introsection .introbox {
          justify-content: space-between;
          overflow: hidden;
          flex-direction: column;
        }
        .introsection .introbox .introleftbox {
          width: 100%;
        }
        .introsection .introbox .introleftbox .introDescBox > h3 {
          font-size: 1.7rem;
          line-height: 48px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudytitle {
          font-size: 2.8rem;
          font-weight: 275;
          line-height: 17px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudysubtitle {
          font-size: 1.5rem;
          line-height: 13.22px;
        }
        .introsection .introbox .introleftbox .introicons .inner .introiconbox {
          width: 30px;
          height: 30px;
        }
        .introsection .introbox .introrightbox {
          width: 100%;
          overflow: hidden;
          justify-content: center;
        }
        .introsection .introbox .introrightbox .mobileframebox {
          width: 45vw;
          position: absolute;
          overflow: hidden;
        }
      }

      @media screen and (min-width: 1024px) and (max-width: 1323px) {
        .introsection {
          overflow: hidden !important;
        }
        .introsection .introbox {
          justify-content: space-between;
          overflow: hidden;
          flex-direction: row;
        }
        .introsection .introbox .introleftbox {
          width: 100%;
        }
        .introsection .introbox .introleftbox .introDescBox > h3 {
          font-size: 1.7rem;
          line-height: 48px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudytitle {
          font-size: 2.8rem;
          font-weight: 275;
          line-height: 17px;
        }
        .introsection .introbox .introleftbox .contentbox .casestudysubtitle {
          font-size: 1.5rem;
          line-height: 13.22px;
        }
        .introsection .introbox .introleftbox .introicons .inner .introiconbox {
          width: 30px;
          height: 30px;
        }
        .introsection .introbox .introrightbox {
          width: 100%;
          overflow: hidden;
          justify-content: center;
        }
        .introsection .introbox .introrightbox .mobileframebox {
          width: 45vw;
          position: absolute;
          overflow: hidden;
        }
      }

      /* ------------------- Project Overview ----------------- */

      /* -------- Project Overview Section ----------- */
      .projectOverview {
        height: 80vh;
        display: flex;
        flex-direction: row;
        box-sizing: border-box;
      }
      .projectOverview .overviewleftbox {
        width: 45%;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        height: 100%;
      }
      .background-gridbox {
        width: 90%;
        background-image: url("https://equitysofttechnologies.com/wp-content/uploads/2025/06/gridframe.webp");
        background-size: 100% 100%;
        background-position: top;
        background-repeat: no-repeat;
        height: 100vh;
        position: relative;
      }
      .background-gridbox .project-overview-box1 {
        width: 366px;
        height: 190px;
        position: absolute;
      }
      .background-gridbox .project-overview-box2 {
        width: 384px;
        height: 280px;
        position: absolute;
        top: 140px;
        right: 5vw;
      }
      .background-gridbox .project-overview-card1 {
        width: 209px;
        height: 202px;
        position: absolute;
        top: 40px;
        right: 2vw;
      }
      .background-gridbox .project-overview-card2 {
        width: 179px;
        height: 202px;
        position: absolute;
        top: 33vh;
        left: 10vw;
      }
      .background-gridbox .project-overview-box3 {
        width: 384px;
        height: 180px;
        position: absolute;
        bottom: 0vh;
        left: 15vw;
      }
      .projectOverview .overviewrightbox {
        width: 55%;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
      }
      .projectOverview .overviewrightbox .overviewsubtitlw {
        font-size: 2.1rem;
        font-weight: 500;
        letter-spacing: 1.5px;
        line-height: 40px;
      }
      .projectOverview .overviewrightbox > p {
        font-weight: 300;
        font-size: 1.5rem;
        line-height: 45px;
        text-align: center;
      }

      @media only screen and (max-width: 1023px) {
        /* ------ Common Parts ---------- */
        .projectOverview {
          height: 100vh;
          align-items: center;
          justify-content: space-evenly;
          flex-direction: column-reverse;
        }
        .projectOverview .overviewleftbox {
          width: 100%;
          height: 50vh;
        }
        .projectOverview .overviewrightbox {
          width: 90%;
          height: 40vh;
        }
        .projectOverview .overviewrightbox .overviewsubtitlw {
          font-size: 1.2rem;
          font-weight: 500;
          letter-spacing: 1.5px;
          line-height: 30px;
          margin-top: 20px;
        }
        .projectOverview .overviewrightbox > p {
          font-weight: 300;
          font-size: 1rem;
          line-height: 30px;
          margin-top: -2px;
        }
        /* ------ Project Overview ------- */
        .SynopsisSection {
          height: auto;
        }
        .SynopsisSection .synopsiscontentbox {
          width: 90%;
          position: relative;
        }
        .SynopsisSection .synopsiscontentbox .synopsiscontent {
          text-align: center;
          font-size: 18px;
          line-height: 43px;
        }

        .SynopsisSection .synopsisbadgesbox {
          display: none;
        }
        .background-gridbox .project-overview-box1 {
          width: 226px;
          height: 120px;
        }
        .background-gridbox .project-overview-box2 {
          width: 304px;
          height: 220px;
          top: 100px;
          right: 5vw;
        }
        .background-gridbox .project-overview-card1 {
          width: 129px;
          height: 142px;
          top: 40px;
          right: 2vw;
        }
        .background-gridbox .project-overview-card2 {
          width: 120px;
          height: 142px;
          top: 20vh;
          left: 10vw;
        }
        .background-gridbox .project-overview-box3 {
          width: 224px;
          height: 120px;
          bottom: 2vh;
          left: 30vw;
        }
      }
      /* --------------- Project Features ---------------- */

      .projct-feature-section {
        height: auto;
        display: flex;
        flex-direction: row;
        overflow: hidden;
        padding-bottom: 40px;
      }
      .projct-feature-section .features-details-box {
        display: flex;
        flex-direction: column;
        gap: 10px;
      }
      .projct-feature-section .features-details-box .feature-content {
        display: flex;
        align-items: center;
        gap: 15px;
      }
      .projct-feature-section .projct-feature-outerbox {
        width: 60%;
        padding: 60px 0px 60px 60px;
        z-index: 8;
        display: flex;
        flex-direction: column;
        gap: 30px;
        box-sizing: border-box;
      }

      .projct-feature-section .projct-feature-outerbox .arrowtikicon {
        width: 45px;
        height: 45px;
      }
      .projct-feature-section .projct-feature-outerbox .feature-text-content {
        font-size: 22px;
        line-height: 40px;
        letter-spacing: 1px;
        font-family: "Poppins";
      }
      .feature-description-outerbox1 {
        display: block;
      }
      .feature-description-outerbox1 .first-title-dscription-boxs {
        display: flex;
        gap: 25px;
        flex-direction: row;
      }
      .description-box1 {
        background: linear-gradient(
          180deg,
          rgba(255, 255, 255, 0.5) 0%,
          rgba(255, 255, 255, 0) 105.35%
        );
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        justify-content: start;
        align-items: center;
        margin: 0;
        padding: 20px;
        text-align: center;
      }
      .description-box2 {
        background: linear-gradient(
          180deg,
          rgba(255, 255, 255, 0.5) 0%,
          rgba(255, 255, 255, 0) 105.35%
        );
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        justify-content: start;
        align-items: center;
        margin: 0;
        padding: 20px;
        text-align: center;
      }
      .description-box3 {
        background: linear-gradient(
          180deg,
          rgba(255, 255, 255, 0.5) 0%,
          rgba(255, 255, 255, 0) 105.35%
        );
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        justify-content: start;
        align-items: center;
        margin: 0;
        padding: 20px;
        text-align: center;
      }
      .desc-box-title {
        font-family: "Poppins";
        font-weight: 500;
        font-size: 25px;
        line-height: 25px;
        letter-spacing: 1px;
        text-align: center;
      }
      .desc-box-description {
        font-family: "Poppins";
        font-weight: 300;
        font-size: 20px;
        line-height: 35px;
        letter-spacing: 1px;
        text-align: center;
      }
      .project-feature-mobileimagebox {
        position: relative;
        width: 40%;
        box-sizing: border-box;
      }
      .feature-mobile-image-backgraund {
        position: absolute;
        top: 0;
        right: 0vh;
        z-index: 40;
      }
      .feature-mobile-imagebox {
        position: absolute;
        top: 5vh;
        z-index: 50;
        right: 0vw;
        width: 600px;
        box-sizing: border-box;
      }
      .feature-backgarund-image {
        display: block;
        position: absolute;
        bottom: -10vh;
        right: 0;
        z-index: 40;
        height: 455px;
        width: 550px;
      }
      .feature-description-box-mobile {
        display: none;
        margin-top: 0vh;
      }
      .feature-description-box-web {
        display: block;
      }

      @media only screen and (max-width: 1024px) {
        .projct-feature-section {
          height: auto;
          flex-direction: column;
        }
        .projct-feature-section .features-details-box {
          display: flex;
          flex-direction: column;
          gap: 10px;
        }
        .projct-feature-section .features-details-box .feature-content {
          display: flex;
          align-items: center;
          gap: 15px;
        }
        .feature-description-outerbox1 .first-title-dscription-boxs {
          flex-direction: column;
        }
        .projct-feature-section .projct-feature-outerbox .feature-text-content {
          font-size: 16px;
          line-height: 20px;
        }
        .projct-feature-section .projct-feature-outerbox {
          width: 100%;
          padding: 30px 0px 30px 30px;
          gap: 20px;
        }
        .projct-feature-section .projct-feature-outerbox .arrowtikicon {
          width: 30px;
          height: 30px;
        }
        .project-feature-mobileimagebox {
          position: relative;
          width: 100%;
        }
        .feature-description-box-mobile {
          display: block;
          width: 90%;
          margin: auto;
        }
        .feature-description-box-web {
          display: none;
          padding-top: 80vh;
        }
        .feature-backgarund-image {
          display: none;
        }
        .feature-mobile-image-backgraund {
          position: absolute;
          top: 0;
          right: 0vh;
          z-index: 40;
          /* width: 100%; */
        }
        .feature-mobile-imagebox {
          position: relative;
          top: 5vh;
          z-index: 50;
          right: 0vw;
          width: 100%;
          box-sizing: border-box;
        }
        .desc-box-title {
          font-size: 20px;
        }
        .desc-box-description {
          font-size: 16px;
        }
      }

      @media only screen and (min-width: 724px) and (max-width: 1024px) {
        .background-gridbox {
          width: 50%;
        }
      }

      /* ------------- display Mobiles section ------------ */

      .display-mobiles-section {
        height: 100vh;
        overflow: hidden;
      }
      .tag-list {
        display: flex;
        flex-shrink: 0;
        flex-direction: column;
        gap: 0.21rem 0.51rem;
        position: relative;
        transform: rotate(-55deg);
        margin-left: -70vw;
      }
      .tag-list .loop-slider {
        .inner {
          display: flex;
          width: fit-content;
          animation-name: loop;
          animation-timing-function: linear;
          animation-iteration-count: infinite;
          animation-direction: var(--direction);
          animation-duration: 30s;
        }
      }

      .tag-list .loop-slider .inner .tag .device-frame-box {
        width: 600px;
        height: 320px;
      }

      @keyframes loop {
        0% {
          transform: translateX(0);
        }
        100% {
          transform: translateX(-50%);
        }
      }

      .display-mobiles-section {
        height: 100vh;
        overflow: hidden;
      }
      .device-frame-box {
        width: 600px;
        height: 320px;
      }

      @media only screen and (max-width: 500px) {
        .display-mobiles-section {
          height: 40vh;
          overflow: hidden;
        }
        .tag-list {
          width: 450%;
          max-width: 280%;
          display: flex;
          flex-shrink: 0;
          flex-direction: column;
          gap: 0.21rem 0.51rem;
          position: relative;
          overflow: hidden;
          transform: rotate(-55deg);
        }

        .device-frame-box {
          width: 100px;
          height: 120px;
        }

        .tag-list .loop-slider .inner .tag .device-frame-box {
          width: 300px;
          height: 150px;
        }
      }

      /* -------------- problem statement ------------------ */

      .statmentsection {
        display: flex;
        justify-content: space-between;
        position: relative;
        width: 100%;
        overflow: hidden;
      }
      .contentbox2 .boxtitleimage2 {
        position: absolute;
        top: 0vh;
      }
      .contentbox2 .boxtitleimage2 .girlimage {
        width: 60px;
        height: 150px;
      }
      .polygonskeleton2 {
        position: absolute;
        left: 45%;
        top: 35%;
      }
      .polygonskeleton2 img {
        height: 130px;
        width: 130px;
      }
      .stringlineVector {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
      }

      .statementcontentbox {
        margin-top: 8rem;
      }

      .statmentsection {
        padding: 4rem 0;
      }

      .statmentsection .leftstatmentbox {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 50%;
        position: relative;
      }

      .girlImage {
        position: absolute;
        z-index: 2;
        max-width: 50px;
        top: 100px;
      }

      .statmentsection .leftstatmentbox .contentbox2 {
        width: 90%;
        height: 100%;
        background-image: url("./utils/Polygon3.png");
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center; /* Set the background color to red */
        margin: auto;
        flex-direction: column;
        box-sizing: border-box;
        position: relative;
      }
      .statmentsection
        .leftstatmentbox
        .contentbox2
        .statementcontentbox
        .content {
        display: flex;
        align-items: center;
        gap: 10px;
        /* width: 85%; */
        padding: 0 1rem;
        margin-bottom: 14px;
      }
      .statmentsection
        .leftstatmentbox
        .contentbox2
        .statementcontentbox
        .content
        img {
        width: 40px;
        height: 40px;
      }
      .statmentsection
        .leftstatmentbox
        .contentbox2
        .statementcontentbox
        .content
        .contenttext {
        font-size: 1rem;
        text-align: start;
        font-family: "Poppins";
      }
      @media only screen and (max-width: 1024px) {
        .statmentsection {
          flex-direction: column;
          height: auto;
          padding: 4rem 0;
          overflow: hidden;
          width: 100%;
        }
        .statmentsectionsub {
          flex-direction: column;
        }

        .statmentsection .leftstatmentbox {
          width: 100%;
          left: 0%;
          top: 20%;
        }
        .polygonskeleton2 {
          position: relative;
          left: 0;
          width: 60%;
          box-sizing: border-box;
          margin: 0 auto;
        }
        .polygonskeleton2 img {
          height: 100%;
          width: 100%;
        }
        .contentbox2 .boxtitleimage2 {
          position: absolute;
          top: -2vh;
        }
        .contentbox2 .boxtitleimage2 .girlimage {
          width: 30px;
          height: 80px;
        }
        .statmentsection .leftstatmentbox .contentbox2 {
          width: 100vw;
          height: 50vh;
          background-image: url("./utils/Polygon3.png");
          background-size: contain;
          background-repeat: no-repeat;
          background-position: center;
          display: flex;
          justify-content: center;
          align-items: center;
          text-align: center;
          margin: auto;
          flex-direction: column;
          box-sizing: border-box;
          padding-top: 5vh;
          position: relative;
        }
        .statmentsection
          .leftstatmentbox
          .contentbox2
          .statementcontentbox
          .content {
          display: flex;
          align-items: center;
          gap: 10px;
          width: 80%;
          padding-left: 10vw;
        }
        .statmentsection
          .leftstatmentbox
          .contentbox2
          .statementcontentbox
          .content
          img {
          width: 20px;
          height: 20px;
        }
        .statmentsection
          .leftstatmentbox
          .contentbox2
          .statementcontentbox
          .content
          .contenttext {
          text-align: start;
          font-family: "Poppins";
        }
      }

      /* --------- Company Logo section --------------- */

      /* ----------- Company logo Section ---------- */
      .companylogosection {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: row;
        overflow: hidden;
        position: relative;
        margin: auto;
        font-family: "Red Rose";
        padding: 2rem 0;
      }

      .companylogosection .contentside {
        text-align: start;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 5px;
        height: 30%;
      }
      .companylogosection .contentside .titlecontent {
        font-size: 50px;
        font-weight: 700;
        letter-spacing: 5px;
        line-height: 70px;
      }

      .companylogosection .contentside .underline {
        width: 70%;
        margin: auto;
      }
      /* .companylogosection .logside {
    width: 40%;
  }
  .companylogosection .logside .logocontainer {
    width: 40%;
  }
  .companylogosection .logside .logocontainer .logobox {
    width: 580px;
    position: relative;
    height: 580px;
    margin: auto;
  }
  .companylogosection .logoringcontainer {
    position: absolute;
    top: 50%;
    right: 0%;
    transform: translate(-50%, -50%);
  }
  .companylogosection .logocontainer .logobox .logoringcontainer .logoring {
    width: 380px;
    height: 380px;
  margin-right: -4.5vw;
  } */

      .polygonback {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 300px;
        height: 300px;
      }
      @media only screen and (max-width: 500px) {
        /* ----------- Company logo Section ---------- */
        .companylogosection {
          width: 80%;
          height: 45vh;
          display: flex;
          justify-content: center;
          align-items: center;
          flex-direction: row;
          overflow: hidden;
          position: relative;
          margin: auto;
        }

        .companylogosection .contentside .titlecontent {
          font-size: 28px;
          font-weight: 700;
          letter-spacing: 2px;
          line-height: 40px;
        }
      }

      /* ----------- Dawonload app section -------- */

      .dawonloadappsection {
        overflow: hidden;
      }
      .titilebox {
        border: 1px solid red;
        height: 10vh;
      }
      .imagesOuterContent {
        display: flex;
        justify-content: space-between;
        height: 100%;
        flex-direction: row;
        padding-top: 3rem;
      }

      .imagesOuterContent .firstBox {
        width: 30%;
        height: 100%;
        position: relative;
      }

      .imagesOuterContent .firstBox .absolutegrid {
        width: 100%;
        height: 100%;
        display: block;
      }

      .imagesOuterContent .firstBox .absolutegrid .absolute-grid1 {
        width: 100%;
        height: 100%;
      }

      .imagesOuterContent .firstBox .mobilefirst-box-section .device1 {
        position: absolute;
        bottom: -150px;
        height: 520px;
        right: 8vw;
      }

      .imagesOuterContent .firstBox .mobilefirst-box-section .device2 {
        position: absolute;
        bottom: -200px;
        height: 520px;
        right: 1vw;
      }

      .imagesOuterContent .secondBox {
        width: 30%;
        display: flex;
        justify-items: flex-end;
        align-items: center;
        gap: 30px;
        margin: auto;
      }
      .imagesOuterContent .secondBox .btn1 {
        height: 100%;
        width: 100%;
      }
      .imagesOuterContent .secondBox .btn2 {
        height: 100%;
        width: 100%;
      }
      .imagesOuterContent .thirdbox {
        width: 30%;
        height: 100%;
        margin-top: 0px;
        position: relative;
        /* border: 1px solid red; */
      }

      .imagesOuterContent .thirdbox .grid-box2 {
        width: 100%;
        height: 100%;
        display: block;
      }

      .imagesOuterContent .thirdbox .mobilesecond-box-section .device1 {
        position: absolute;
        bottom: -150px;
        height: 520px;
        left: 4vw;
      }

      .imagesOuterContent .thirdbox .mobilesecond-box-section .device2 {
        position: absolute;
        bottom: -200px;
        height: 520px;
        left: 1vw;
      }

      @media only screen and (max-width: 500px) {
        .mobilesecond-box-section .device1 {
          left: 8vw;
        }
      }

      @media only screen and (max-width: 800px) {
        /* ------ Common Parts ---------- */
        .dawonloadappsection {
          height: 80vh;
          position: relative;
        }
        .imagesOuterContent {
          display: flex;
          justify-content: start;
          flex-direction: column;
        }
        .imagesOuterContent .firstBox {
          display: none;
        }
        .imagesOuterContent .firstBox .absolutegrid {
          display: none;
        }
        .imagesOuterContent .firstBox .mobilefirst-box-section .device1 {
          right: 25vw;
        }
        .imagesOuterContent .firstBox .mobilefirst-box-section .device2 {
          right: 20vw;
        }
        .imagesOuterContent .secondBox {
          width: 90%;
          margin: 0 auto;
          justify-content: center;
        }
        .imagesOuterContent .secondBox .btn1 {
          height: 100%;
          max-width: 200px;
        }
        .imagesOuterContent .secondBox .btn2 {
          height: 100%;
          max-width: 200px;
        }
        .imagesOuterContent .thirdbox .grid-box2 {
          display: none;
        }
        .imagesOuterContent .thirdbox {
          width: 100%;
          height: 100%;
          position: absolute;
          bottom: 15vh;
        }
        .imagesOuterContent .thirdbox .mobilesecond-box-section .device1 {
          bottom: -300px;
        }
        .imagesOuterContent .thirdbox .mobilesecond-box-section .device2 {
          bottom: -400px;
          left: 30vw;
        }
        .company-sucess {
          flex-direction: column;
        }

        .companylogosection {
          height: auto;
        }
      }

      /* ----------- Testimonials Section ------------ */
      .testimonialsSection {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        box-sizing: border-box;
        gap: 20px;
        padding-bottom: 80px;
        overflow: hidden;
      }
      .intro-skeleton {
        position: absolute;
        left: 0;
        top: 35px;
        z-index: 78;
        width: 100%;
      }
      .grid-skeleton1 {
        position: absolute;
        width: 450px;
        left: 12vw;
        top: 80px;
        z-index: 42;
      }
      .grid-skeleton2 {
        position: absolute;
        width: 450px;
        right: 12vw;
        bottom: 0px;
        z-index: 42;
      }
      .Badge1 {
        width: 127px;
        position: absolute;
        left: 12vw;
        top: 5vh;
        z-index: 42;
        display: block;
      }
      .Badge2 {
        width: 127px;
        position: absolute;
        right: 12vw;
        bottom: 0px;
        z-index: 42;
        display: block;
      }
      .profile-box {
        border-radius: 50%;
        height: 180px;
        width: 180px;
        display: flex;
        justify-content: center;
        align-items: start;
        overflow: hidden;
        padding: 5px;
        border: 5px solid rgba(156, 227, 221, 1);
        position: absolute;
        top: -80px;
        left: 38%;
        background: rgba(156, 227, 221, 1);
        z-index: 58;
      }
      .profile-box .profileimg {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        object-position: top;
      }
      .testimonial-content-box {
        width: 700px;
        border-radius: 70px 70px 150px 150px;
        background-image: linear-gradient(0deg, #87beba, #87beba),
          linear-gradient(
            74.04deg,
            #27837e -13.4%,
            #70afab 22.41%,
            #b2d8d4 103.42%
          );
        display: flex;
        align-items: center;
        margin: auto;
        margin-top: 150px;
        position: relative;
        z-index: 50;
        padding-top: 7rem;
      }

      .testimonial-content-box .testimonial-content {
        width: fit-content;
        margin: auto;
        /* margin-top: 15rem; */
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 1rem;
      }

      .testimonial-content-box .testimonial-content .text-content {
        font-family: "Poppins";
        font-size: 18px;
        text-align: center;
        line-height: 50px;
      }
      .testimonial-content-box .testimonial-content .logoicon {
        width: 60px;
      }
      .testimonial-content-box .sideline-content-icon1 {
        width: 70px;
        position: absolute;
        left: -35px;
        z-index: 58;
      }
      .testimonial-content-box .sideline-content-icon2 {
        width: 70px;
        position: absolute;
        right: -35px;
        z-index: 58;
      }
      .testimonalssectionOuterbox {
        padding: 5vh 0vh;
      }
      @media screen and (max-width: 500px) {
        .profile-box {
          left: 27%;
        }
      }

      @media screen and (max-width: 1024px) {
        .testimonial-content-box {
          width: 90%;
          border-radius: 30px 30px 70px 70px;
        }
      }

      /* ---------- Project synopsis ------------ */
      .SynopsisSection {
        padding: 5rem 0;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 0px;
        position: relative;
        width: 100%;
        overflow: hidden;
      }
      .SynopsisSection .synopsiscontentbox {
        width: 75%;
        position: relative;
      }
      .SynopsisSection .synopsiscontentbox .synopsiscontent {
        text-align: center;
        line-height: 43px;
      }
      .SynopsisSection .synopsisbadgesbox {
        position: absolute;
        width: 100%;
      }
      .SynopsisSection .synopsisbadgesbox .badgebox:nth-child(1) {
        position: absolute;
        top: 40px;
        right: 50px;
        height: 150px;
        width: 133px;
      }
      .SynopsisSection .synopsisbadgesbox .badgebox:nth-child(2) {
        position: absolute;
        bottom: 0px;
        left: 40px;
        height: 150px;
        width: 133px;
      }
      .SynopsisSection .synopsisbadgesbox .badgebox:nth-child(3) {
        position: absolute;
        bottom: 0px;
        right: 40px;
        height: 150px;
        width: 133px;
      }
      .SynopsisSection .synopsisbadgesbox .badgebox:nth-child(4) {
        position: absolute;
        top: 40px;
        left: 50px;
        height: 150px;
        width: 133px;
      }
      .SynopsisSection .synopsisbadgesbox .badgebox:nth-child(4) {
        position: absolute;
        top: 40px;
        left: 50px;
        height: 150px;
        width: 133px;
      }
      @media only screen and (max-width: 500px) {
        .SynopsisSection {
          height: 40vh;
          display: flex;
          justify-content: start;
          align-items: center;
          flex-direction: column;
          gap: 0px;
          padding: 5vh 0vh;
        }
        .SynopsisSection {
          height: 60vh;
        }
        .SynopsisSection .synopsiscontentbox {
          width: 90%;
          position: relative;
        }
        .SynopsisSection .synopsiscontentbox .synopsiscontent {
          text-align: center;
          line-height: 35px;
        }
        .SynopsisSection .synopsisbadgesbox {
          display: none;
        }
      }

      /* --------- Design Sysytem ----------- */

      .designSysytemsection {
        height: auto;
        width: 100%;
        display: flex;
        justify-content: start;
        gap: 20px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding-top: 5vh;
        padding-bottom: 5vh;
        box-sizing: border-box;
        overflow: hidden;
      }
      .designSysytemsection .design-section-box {
        display: flex;
        flex-direction: row;
        gap: 40px;
        width: 100%;
        height: 100%;
        box-sizing: border-box;
        margin: auto;
      }
      .designSysytemsection .design-section-box .left-section-box {
        display: flex;
        flex-direction: column;
        gap: 10px;
        justify-content: space-between;
        width: 60%;
        box-sizing: border-box;
        margin: auto;
        height: 100%;
      }
      .designSysytemsection
        .design-section-box
        .left-section-box
        .left-first-section {
        display: flex;
        gap: 20px;
        overflow: hidden;
        flex-wrap: nowrap;
        box-sizing: border-box;
        height: 100%;
      }
      .designSysytemsection
        .design-section-box
        .left-section-box
        .left-first-section
        .shade-box {
        width: 200px;
        height: 250px;
        margin: auto;
        box-sizing: border-box;
        height: 100%;
      }
      .designSysytemsection
        .design-section-box
        .left-section-box
        .left-first-section
        .shade-container {
        width: 100%;
        height: 250px;
        overflow: hidden;
        margin: auto;
        box-sizing: border-box;
        height: 100%;
      }
      .designSysytemsection .design-section-box .right-section-box {
        width: 40%;
        height: 100%;
        overflow: hidden;
      }
      @media only screen and (max-width: 500px) {
        .designSysytemsection {
          height: auto;
          padding-top: 30px;
          padding-bottom: 30px;
        }
        .designSysytemsection .design-section-box {
          flex-direction: column;
        }
        .designSysytemsection .design-section-box .left-section-box {
          justify-content: space-between;
          width: 100%;
        }

        .designSysytemsection
          .design-section-box
          .left-section-box
          .left-first-section {
          gap: 10px;
          flex-wrap: wrap;
        }
        .designSysytemsection .design-section-box .right-section-box {
          width: 100%;
          height: 100%;
          overflow: hidden;
        }
      }
      @media only screen and (min-width: 1024px) {
        .description-box3 {
          width: 70%;
        }
        .SynopsisSection .synopsisbadgesbox {
          display: block;
        }
      }

      .container {
        width: 100%;
        max-width: 500px;
        background: linear-gradient(
          145deg,
          rgba(148, 215, 210, 0.7),
          rgba(212, 240, 238, 0.9)
        );
        border-radius: 40px;

        padding: 40px 30px 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        position: relative;
        /* Create the house/pentagon shape using clip-path */
        clip-path: polygon(
          0% 40%,
          /* Left top corner */ 50% 0%,
          /* Top middle point */ 100% 40%,
          /* Right top corner */ 100% 100%,
          /* Right bottom corner */ 0% 100% /* Left bottom corner */
        );
      }

      /* Inner content wrapper to prevent content from being clipped */
      .content-wrapper {
        padding-top: 8rem; /* Add padding to move content down from the angled top */
        display: flex;
        flex-direction: column;
        gap: 1rem;
      }

      .content-wrapper .content {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .check-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 16px;
      }

      .check-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 24px;
        height: 24px;
        background-color: #3ca9a0;
        border-radius: 5px;
        margin-right: 10px;
        flex-shrink: 0;
      }

      .check-icon svg {
        width: 16px;
        height: 16px;
        fill: white;
      }

      .check-text {
        color: #1d4d49;
        font-size: 16px;
        line-height: 24px;
        font-weight: 500;
      }

      .typo-fixed::first-letter {
        text-transform: uppercase;
      }

      .statmentsectionsub {
        width: 90%;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 4rem;
      }

      .content-wrapper img {
        width: 20px;
      }

      .company-sucess {
        width: 90%;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
      }

      #middle-orbit {
        width: 225px;
        height: 225px;
        border: 2px rgba(157, 202, 199, 0.7) solid;
        border-radius: 100%;
        -webkit-animation: rotate 15s linear infinite;
        animation: rotate 15s linear infinite;
      }
      .middle-orbit-cirlces {
        position: absolute;
        top: -20px;
        left: 100px;
        width: 30px;
        border-radius: 100%;
      }
      .middle-orbit-cirlces-two {
        position: absolute;
        top: 90px;
        left: 205px;
        width: 30px;
      }

      .middle-orbit-cirlces-three {
        position: absolute;
        top: 85px;
        left: -15px;
        width: 30px;
      }

      .middle-orbit-cirlces-four {
        position: absolute;
        bottom: -20px;
        left: 100px;
        width: 30px;
      }
      .middle-orbit-cirlces-five {
        position: absolute;
        top: 13px;
        left: 20px;
        width: 30px;
      }
      .middle-orbit-cirlces-six {
        position: absolute;
        bottom: 15px;
        left: 16px;
        width: 30px;
      }
      .middle-orbit-cirlces-seven {
        position: absolute;
        top: 13px;
        right: 20px;
        width: 30px;
      }
      .middle-orbit-cirlces-eight {
        position: absolute;
        bottom: 15px;
        right: 16px;
        width: 30px;
      }

      .outer-orbit {
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 2px solid rgba(157, 203, 199, 0.2);
      }

      .outer-orbit-big {
        position: relative;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 20px solid rgba(157, 203, 199, 0.2);
      }

      .outer-orbit-main {
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 2px solid rgba(157, 203, 199, 0.2);
      }

      .logo-orbit {
        position: absolute;
        top: 50%;
        right: 50%;
        transform: translate(50%, -50%);
        padding: 2rem;
        background-color: rgba(157, 203, 199, 0.2);
        width: 130px;
        height: 130px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .orbit-ripple {
        padding: 2rem;
        border-radius: 50%;
        position: absolute;
        background-color: rgba(157, 203, 199, 0.5);
        animation: ripple 1.5s ease-out infinite;
      }

      .logo-orbit > img {
        width: 70px;
      }

      @keyframes rotate {
        100% {
          -webkit-transform: rotate(360deg);
          -moz-transform: rotate(360deg);
          -ms-transform: rotate(360deg);
          -o-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }

      @keyframes ripple {
        from {
          opacity: 1;
          transform: scale(0);
        }
        to {
          opacity: 0;
          transform: scale(3);
        }
      }
    </style>
     <?php wp_head(); ?>
  </head>
  <body>
    <!-- -------- Intro Section --------- -->
    <section class="introsection" style="width: 100%; overflow: hidden">
      <img
        src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/Gridlayers-scaled.webp"
        alt="introduction"
        style="height: 100%; width: 100%"
      />
      <div class="introbox">
        <div class="introleftbox">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/intrologo.webp"
            style="width: 120px; height: 110px"
            alt="intrologo"
          />
          <div class="contentbox" style="text-align: center">
            <div class="introtitleanimateboxz">
              <h1 class="casestudytitle">
                Personality<span style="font-weight: 900">View</span>
              </h1>
            </div>
            <h3 class="casestudysubtitle">PERSONALITY TYPES | TEST | MATCH</h3>
          </div>
          <div class="introDescBox">
            <h3 style="color: #fff">
              Discover Your Personality <br />
              <span style="color: #000">Navigate the Depths </span> of
              <br />
              Your Inner Self with <br />
              Personality View!
            </h3>
          </div>
          <div class="introicons">
            <div class="inner">
              <div class="introiconbox">
                <img
                  style="height: 100%; width: 100%"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/figmaicon.png"
                  alt="figma"
                />
              </div>
              <div class="introiconbox">
                <img
                  style="height: 100%; width: 100%"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/fluttericon.png"
                  alt="flutter"
                />
              </div>
              <div class="introiconbox">
                <img
                  style="height: 100%; width: 100%"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/firebaseicon.webp"
                  alt="firebase"
                />
              </div>
              <div class="introiconbox">
                <img
                  style="height: 100%; width: 100%"
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/jsicon.webp"
                  alt="javascript"
                />
              </div>
            </div>
          </div>
        </div>
        <div class="introrightbox">
          <div class="mobileframebox">
            <img
              data-aos="zoom-in"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/introrightframe.webp"
              style="width: 100%; height: 100%"
              alt="mobileframebox"
            />
          </div>
        </div>
      </div>

      <div class="badgesContainer">
        <img class="intro-badge1 floating" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/estj.webp" alt="estj" />
        <img class="intro-badge2 floating" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/infj.webp" alt="infj" />
        <img class="intro-badge3 floating" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/istp.webp" alt="istp" />
        <img class="intro-badge4 floating" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/estp.webp" alt="estp" />
      </div>
    </section>
    <!-- -------- project Overview --------- -->
    <section class="projectOverview" style="width: 100%; overflow: hidden">
      <div class="overviewleftbox">
        <div class="background-gridbox">
          <div class="project-overview-box1" data-aos="fade-up">
            <img
              class="animaterotatemycard"
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/box1.png"
              alt="project-overview-1"
            />
          </div>
          <div class="project-overview-box2" data-aos="fade-up">
            <img
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/box2.png"
              alt="project-overview-2"
            />
          </div>
          <div class="project-overview-card1" data-aos="zoom-in">
            <img
              class="zoomInOutanimate"
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/card1.png"
              alt="project-overview-3"
            />
          </div>
          <div class="project-overview-card2" data-aos="zoom-in">
            <img
              class="zoomInOutanimate"
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/card2.png"
              alt="project-overview-4"
            />
          </div>
          <div class="project-overview-box3" data-aos="fade-up">
            <img
              class="animaterotatemycard"
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/box3.png"
              alt="project-overview-5"
            />
          </div>
        </div>
      </div>
      <div class="overviewrightbox">
        <div class="titleContainer">
          <h2 class="titletext">
            Project
            <span style="color: rgba(69, 132, 128, 1)"> Overview</span>
          </h2>
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" alt="underline" />
        </div>

        <h2 class="overviewsubtitlw" style="text-align: center">
          Exploring Self-Discovery Journey
        </h2>
        <p>
          <span data-aos="fade-down">
            Embark on an illuminating journey of self-discovery with
          </span>
          <span data-aos="fade-down">
            Personality View. Our innovative app offers personalized insights,
          </span>
          <span data-aos="fade-down">
            empowering users to explore their unique traits, relationships, and
          </span>
          <span data-aos="fade-down">
            career paths. Dive deep into your personality and navigate life with
          </span>
          <span data-aos="fade-down"> clarity and confidence </span>
        </p>
      </div>
    </section>
    <!-- -------- project Features --------- -->
    <section class="projct-feature-section">
      <div class="projct-feature-outerbox">
        <div
          class="titleContainer"
          style="align-items: start; text-align: start"
        >
          <div class="titletext">
            <span>Project</span>
            <span style="color: rgba(69, 132, 128, 1)">Features</span>
          </div>
          <div class="underline">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp"
              style="width: 70%"
              alt="underline"
            />
          </div>
        </div>

        <div class="features-details-box">
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              Personalized Insights
            </Typography>
          </div>
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              Compatibility Analysis
            </Typography>
          </div>
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              Comprehensive Questionnaire
            </Typography>
          </div>
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              Multiple Personality Types
            </Typography>
          </div>
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              User-Friendly Interface
            </Typography>
          </div>
          <div class="feature-content">
            <div class="arrowtikicon">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/arrowtik.png"
                style="width: 100%; height: 100%"
                alt="arrowtik"
              />
            </div>
            <Typography class="feature-text-content">
              Premium Options
            </Typography>
          </div>
        </div>
        <div class="feature-description-box-web">
          <div class="feature-description-outerbox1">
            <div style="display: flex; flex-direction: column; gap: 20px">
              <div class="first-title-dscription-boxs">
                <div data-aos="fade-up" class="description-box1">
                  <h3 class="desc-box-title">Visualize Traits</h3>
                  <p class="desc-box-description">
                    Explore a graphical representation of your personality
                    traits, providing a visual insight into your unique
                    characteristics.
                  </p>
                </div>

                <div data-aos="fade-up" class="description-box2">
                  <h3 class="desc-box-title">Unique Traits Unveiled</h3>
                  <p class="desc-box-description">
                    Discover your unique personality traits with Personality
                    View's comprehensive analysis. Unveil your introverted
                    nature, empathetic feelings, providing valuable insights
                    into your behaviors and preferences.
                  </p>
                </div>
              </div>
              <div class="description-box3">
                <h3 class="desc-box-title">Embodying Your Personality Type</h3>
                <p class="desc-box-description">
                  Discover renowned personalities, drawing inspiration from
                  their traits. Align your journey of self-discovery with
                  celebrated figures who share personality type
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="project-feature-mobileimagebox">
        <div class="feature-mobile-image-backgraund">
          <img
            class="animaterotatemycard"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/polygonskeleton.webp"
            style="width: 100%; height: 100%"
            alt="polygonskeleton"
          />
        </div>
        <div class="feature-mobile-imagebox">
          <img
            class="zoomInOutanimate"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/mobilefold.webp"
            style="width: 100%; height: 100%"
            alt="mobilefold"
          />
        </div>
        <div class="feature-backgarund-image">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/Polygonbackgraund.webp"
            style="width: 100%; height: 100%"
            alt="Polygonbackgraund"
          />
        </div>
      </div>
      <div class="feature-description-box-mobile">
        <div class="feature-description-outerbox1">
          <div style="display: flex; flex-direction: column; gap: 20px">
            <div class="first-title-dscription-boxs">
              <div data-aos="fade-up" class="description-box1">
                <h3 class="desc-box-title">Visualize Traits</h3>
                <p class="desc-box-description">
                  Explore a graphical representation of your personality traits,
                  providing a visual insight into your unique characteristics.
                </p>
              </div>

              <div data-aos="fade-up" class="description-box2">
                <h3 class="desc-box-title">Unique Traits Unveiled</h3>
                <p class="desc-box-description">
                  Discover your unique personality traits with Personality
                  View's comprehensive analysis. Unveil your introverted nature,
                  empathetic feelings, providing valuable insights into your
                  behaviors and preferences.
                </p>
              </div>
            </div>
            <div class="description-box3">
              <h3 class="desc-box-title">Embodying Your Personality Type</h3>
              <p class="desc-box-description">
                Discover renowned personalities, drawing inspiration from their
                traits. Align your journey of self-discovery with celebrated
                figures who share personality type
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ----------- Display Mobile ------------ -->
    <section
      class="display-mobiles-section"
      style="height: 100vh; overflow: hidden"
    >
      <div class="tag-list">
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: reverse"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: normal"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: reverse"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: normal"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: reverse"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: normal"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
        <div
          class="loop-slider"
          style="--duration: 1951ms; --direction: reverse"
        >
          <div class="inner">
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame5h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame8h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame6h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame7h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
            <div class="tag">
              <div class="device-frame-box">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1h.webp"
                  style="width: 100%; height: 100%; transform: rotate(180deg)"
                  alt="personality-view"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ----------- Display problem statments ---------------- -->
    <section class="statmentsection">
      <div class="stringlineVector">
        <img class="lineVectorimage" src="<?php echo get_site_url();?>/wp-content/uploads/2025/07/lineVector-scaled.webp" alt="lineVectorimage" />
      </div>
      <div class="statmentsectionsub">
        <div class="leftstatmentbox">
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/boyimage.webp" alt="boyimage" class="girlImage floating" />
          <div class="titleContainer" style="margin-bottom: 5rem">
            <h3 class="titletext">
              Problem
              <span style="color: rgba(69, 132, 128, 1)">Statement</span>
             </h3>
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" alt="underline" />
          </div>
          <div class="container">
            <div class="content-wrapper">
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Understanding self-awareness and growth needs.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  ddressing complexities of personality impact.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Providing reliable self-assessment tools.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Enhancing user experience with premium features.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="polygonskeleton2 skeletoncontainer">
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/polygonskeleton2.webp" alt="polygonskeleton2" />
        </div>
        <!-- <div class="leftstatmentbox">
        <div class="titleContainer" style="margin-bottom: 20px">
          <h1 class="titletext">
            Possible
            <span style="color: rgba(69, 132, 128, 1)">Solution</span>
          </h1>
          <img
            src="./utils/underline.png"
            alt="underline"
          />
        </div>
        <div class="contentbox2">
          <div class="boxtitleimage2">
            <img
              class="girlimage floating"
              src="./utils/girlimage.png"
              alt=""
            />
          </div>
          <div class="statementcontentbox">
            <div class="content">
              <img
                src="./utils/rightboxtik.png"
                class="contentarrowTik"
                alt=""
              />
              <p class="contenttext">
                Intuitive personality assessment tool for self-awareness.
              </p>
            </div>
            <div class="content">
              <img src="./utils/rightboxtik.png" alt="" />
              <p class="contenttext">Personalized recommendations for growth</p>
            </div>
            <div class="content">
              <img src="./utils/rightboxtik.png" alt="" />
              <p class="contenttext">
                Regular updates for continuous improvement.
              </p>
            </div>
            <div class="content">
              <img src="./utils/rightboxtik.png" alt="" />
              <p class="contenttext">
                Comprehensive resources for holistic personal development.
              </p>
            </div>
          </div>
        </div>
      </div> -->

        <div class="leftstatmentbox">
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/girlimage.webp" alt="girlimage" class="girlImage floating" />
          <div class="titleContainer" style="margin-bottom: 5rem">
            <h3 class="titletext">
              Problem
              <span style="color: rgba(69, 132, 128, 1)">Statement</span>
             </h3>
            <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" alt="underline" />
          </div>
          <div class="container">
            <div class="content-wrapper">
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Understanding self-awareness and growth needs.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  ddressing complexities of personality impact.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Providing reliable self-assessment tools.
                </p>
              </div>
              <div class="content">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/rightboxtik.webp" alt="rightboxtik" />
                <p class="contenttext">
                  Enhancing user experience with premium features.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- --------- Company add Section ------------ -->
    <section class="companylogosection" style="width: 100%; overflow: hidden">
      <div class="company-sucess">
        <div class="contentside">
          <h4 class="titlecontent">
            <span>LOOKING TO </span> LAUNCH <br />A
            <span style="color: rgba(69, 132, 128, 1)"> SUCCESSFUL </span>
            PRODUCT ?
          </h4>
          <div class="underline">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp"
              style="width: 100%"
              alt="underline"
            />
          </div>
        </div>
        <div class="outer-orbit-main">
          <div class="outer-orbit-big">
            <div class="outer-orbit">
              <div id="middle-orbit">
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-location.svg"
                  class="middle-orbit-cirlces" alt="ecommerce-location"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-post.svg"
                  class="middle-orbit-cirlces-two" alt="ecommerce-post"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-msg.svg"
                  class="middle-orbit-cirlces-three" alt="ecommerce-msg"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-hand.svg"
                  class="middle-orbit-cirlces-four" alt="ecommerce-hand"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-profile.svg"
                  class="middle-orbit-cirlces-five" alt="ecommerce-profile"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-at.svg"
                  class="middle-orbit-cirlces-six" alt="ecommerce-orbit"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-call.svg"
                  class="middle-orbit-cirlces-seven" alt="ecommerce-call"
                />
                <img
                  src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-web.svg"
                  class="middle-orbit-cirlces-eight" alt="ecommerce-web"
                />
              </div>
              <div class="logo-orbit">
                <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/orbit-logo.svg" alt="ecommerce-logo" />
                <span class="orbit-ripple"></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="polygonback">
        <img
          style="width: 100%; height: 100%"
          src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/addsectionBackgraundpolygon.webp"
          alt="addsectionBackgraundpolygon"
        />
      </div>
    </section>
    <!-- ----------------- Dawonload App Section -------------------- -->
    <section
      class="dawonloadappsection"
      style="padding-top: 3vh; overflow: hidden; text-align: center"
    >
      <div class="titile">
        <div class="titleContainer" style="margin: auto">
          <div
            class="titletext"
            style="font-family: Red Rose; line-height: 45px"
          >
            <span>Discover Yourself:</span><br />
            <span style="color: rgba(69, 132, 128, 1)"
              >Download Personality View</span
            >
          </div>
          <div class="underline" style="width: 100%">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp"
              style="width: 50%"
              alt="underline"
            />
          </div>
        </div>
      </div>
      <div class="imagesOuterContent">
        <div class="firstBox">
          <div class="absolutegrid">
            <img
              class="absolute-grid1"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/gridframe1.webp"
              style="height: 100%"
              alt="gridframe1"
            />
          </div>
          <div class="mobilefirst-box-section">
            <div data-aos="fade-right" class="device1">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame1.webp"
                style="height: 100%"
                alt="gridframe1"
              />
            </div>
            <div class="device2 floating">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame2.webp"
                style="height: 100%"
                alt="gridframe1"
              />
            </div>
          </div>
        </div>
        <div class="secondBox">
          <div class="btn1 zoomInOutanimate">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/googleplay-1.webp"
              style="height: 100%; width: 100%"
              alt="googleplay"
            />
          </div>

          <div class="btn2 zoomInOutanimate">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/appstore-1.webp"
              style="height: 100%; width: 100%"
              alt="appstore"
            />
          </div>
        </div>

        <div class="thirdbox">
          <div class="grid-box2">
            <img
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/gridframe1.webp"
              style="height: 100%; width: 100%"
              alt="gridframe"
            />
          </div>
          <div class="mobilesecond-box-section">
            <div class="device1">
              <img
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame4.webp"
                style="height: 100%; width: 100%"
                alt="gridframe"
              />
            </div>
            <div class="device2">
              <img
                class="floating"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/device-frame3.webp"
                style="height: 100%; width: 100%"
                alt="gridframe"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- -------------------- Client Testimonials ------------------------ -->
    <div
      class="testimonalssectionOuterbox"
      style="width: 100%; overflow: hidden"
    >
      <div class="titleContainer" style="padding: 20px; margin: 0 auto">
        <div class="titletext">
          <span>Client</span>
          <span style="color: rgba(69, 132, 128, 1)">Testimonials</span>
        </div>
        <div
          class="underline"
          style="width: 70%; margin: auto; margin-top: 0px"
        >
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" style="width: 50%" alt="underline" />
        </div>
      </div>

      <section class="testimonialsSection">
        <!-- <div class="intro-skeleton" data-aos="zoom-in">
          <img
            style="width: 100%"
            src="./utils/testimonialsskeleton.png"
            alt=""
          />
        </div> -->
        <div class="grid-skeleton1">
          <img
            data-aos="zoom-in"
            style="width: 100%"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/gridframe1.webp"
            alt="gridframe1"
          />
        </div>
        <div class="Badge1 floating">
          <img style="width: 100%" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/istp.webp" alt="istp" />
        </div>
        <!-- <div class="reppleBox">
          <div class="circles">
            <div class="circle1"></div>
            <div class="circle2"></div>
            <div class="circle3"></div>
            <div class="circle4"></div>
          </div>
        </div> -->
        <div class="grid-skeleton2">
          <img
            data-aos="zoom-in"
            style="width: 100%"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/gridframe.png"
            alt="gridframe"
          />
        </div>
        <div class="Badge2 floating">
          <img style="width: 100%" src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/infj.webp" alt="infj" />
        </div>

        <div class="testimonial-content-box" data-aos="zoom-in">
          <div class="profile-box" data-aos="zoom-out">
            <img class="profileimg" src="<?php echo get_site_url();?>/wp-content/uploads/2025/05/Ellipse-6-1.webp" alt="client" />
          </div>
          <div class="testimonial-content">
            <p class="text-content" data-aos="zoom-in">
              Personality View exceeded my expectations, offering profound
              insights into my personality in just a few clicks. It's intuitive,
              user-friendly, and a game-changer for anyone seeking
              self-awareness. Highly recommended!
            </p>
            <div class="logoicon">
              <img src="{youtubelogo}" style="width: 100%" alt="logoicon" />
            </div>
          </div>

          <div class="sideline-content-icon1">
            <img
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/mark1.webp"
              alt="mark1"
            />
          </div>
          <div class="sideline-content-icon2">
            <img
              style="width: 100%; height: 100%"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/mark2.webp"
              alt="mark2"
            />
          </div>
        </div>
      </section>
    </div>
    <!-- ------------------------  Project synopsis Section  ------------------------ -->
    <section class="SynopsisSection">
      <div class="titleContainer">
        <h2 class="titletext">
          Project
          <span style="color: rgba(69, 132, 128, 1)"> Synopsis</span>
        </h2>
        <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" alt="underline" />
      </div>
      <div class="synopsiscontentbox">
        <p class="synopsiscontent">
          Personality View is a groundbreaking app designed to revolutionize
          <a class="text-blue-400 font-bold !no-underline" href="https://equitysofttechnologies.com/uk/portfolio/discover-your-true-personality-fun-quizzes-for-self-insight-and-growth/">self-awareness and personal growth</a>. Through intuitive assessments,
          personalized insights, and a user-friendly interface, it empowers
          users to understand their unique traits, navigate relationships, and
          unlock their full potential. With robust privacy measures and
          continuous updates, it's the ultimate tool for anyone on a journey of
          self-discovery
        </p>
      </div>
      <div class="synopsisbadgesbox">
        <div class="badgebox">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/cartoon4.png"
            style="width: 100%; height: 100%"
            alt="cartoon4"
          />
        </div>
        <div class="badgebox">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/cartoon1.webp"
            style="width: 100%; height: 100%"
            alt="cartoon1"
          />
        </div>
        <div class="badgebox">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/cartoon2.webp"
            style="width: 100%; height: 100%"
            alt="cartoon2"
          />
        </div>
        <div class="badgebox">
          <img
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/cartoon3.webp"
            style="width: 100%; height: 100%"
            alt="cartoon3"
          />
        </div>
      </div>
    </section>
    <!-- --------------------  Design Sysytem  ------------------ -->
    <section class="designSysytemsection">
      <div class="titleContainer">
        <div class="titletext">
          <span>Design</span>
          <span style="color: rgba(69, 132, 128, 1)">System</span>
        </div>
        <div
          class="underline"
          style="width: 50%; margin: auto; margin-top: 5px"
        >
          <img src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/underline.webp" style="width: 50%" alt="underline" />
        </div>
      </div>
      <div class="design-section-box">
        <div class="left-section-box">
          <div class="left-first-section">
            <div class="shade-box">
              <img
                data-aos="fade-up"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/color1.webp"
                style="width: 100%; height: 100%"
                alt="color"
              />
            </div>
            <div class="shade-box">
              <img
                data-aos="fade-up"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/color2.webp"
                style="width: 100%; height: 100%"
                alt="color"
              />
            </div>
            <div class="shade-box">
              <img
                data-aos="fade-up"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/color3.webp"
                style="width: 100%; height: 100%"
                alt="color"
              />
            </div>
            <div class="shade-box">
              <img
                data-aos="fade-up"
                src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/color4.webp"
                style="width: 100%; height: 100%"
                alt="color"
              />
            </div>
          </div>
          <div class="shade-container">
            <img
              data-aos="fade-down"
              src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/shadecontainer.webp"
              style="width: 100%; height: 100%"
              alt="shadecontainer"
            />
          </div>
        </div>
        <div class="right-section-box">
          <img
            data-aos="fade-right"
            src="<?php echo get_site_url();?>/wp-content/uploads/2025/06/fontstyles.webp"
            style="width: 100%; height: 100%"
            alt="fontstyles"
          />
        </div>
      </div>
    </section>
  </body>
</html>
