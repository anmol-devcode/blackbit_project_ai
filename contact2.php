<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <link rel="stylesheet" href="contact2.css" type="text/css" />
    <title>Document</title>
    <style>
      .full-footer {
        position: relative;
        width: 100%;
        height: 100vh;
        /* border: 1px solid green; */
        background-color: #1b1a1a;
        z-index: 1;
      }
      .right-side-image {
        /* border: 1px solid white; */
        width: 100%;
        position: absolute;
        z-index: -5;
        /* left: 500px; */
        height: 750px;
        display: flex;
        justify-content: end;
      }
      .right-side-image img {
        height: 700px;
      }
      .footer-container {
        display: flex;
        justify-content: space-between;
        /* justify-content:flex-end; */
        padding: 70px 80px;
        background-color: #131212;
        flex-wrap: wrap;
        max-width: 69%;
        margin: 0 auto;
        position: absolute;
        top: 400px;
      }

      .footer-left {
        display: flex;
        flex-direction: column;
        gap: 40px;
        max-width: 70%;
        /* border:1px solid orange;    */
      }
      .footer-top {
        display: flex;
        gap: 60px;
      }

      .footer-logo-text {
        margin-bottom: 20px;
      }
      .footer-logo {
        width: 60px;
        height: 60px;
        background-color: gray;
        border-radius: 8px;
      }
      .footer-logo-text p {
        color: gray;
        font-size: 14px;
        margin: 10px 0;
      }
      .footer-icons-group {
        display: flex;
        gap: 10px;
      }
      .footer-icon {
        font-size: 20px;
        color: white;
        padding: 8px;
        border-radius: 5px;
        background-color: #d9b909;
        cursor: pointer;
      }
      .footer-icon:hover {
        color: gray;
      }

      /* Quick Links */
      .footer-about {
        /* border: 2px solid white; */
        /* padding: 20px; */
      }
      .footer-about h2 {
        color: #d9b909;
        margin-bottom: 15px;
      }
      .footer-about ul li {
        list-style: none;
        margin-bottom: 8px;
        color: gray;
        cursor: pointer;
      }
      .footer-about ul li:hover {
        color: #fce981;
      }

      /* Contact Us */
      .footer-about h3,
      .footer-about h4 {
        color: gray;
        margin-bottom: 8px;
        /* border: 1px solid white; */
      }

      /* Footer bottom row */
      .footer-bottom {
        display: flex;
        flex-direction: column;
        gap: 20px;
      }

      /* Email subscription */
      .footer-email {
        /* border:1px solid white; */
        margin-top: 100px;
      }
      .footer-email form {
        display: flex;
        gap: 15px;
      }
      .footer-email input[type="email"] {
        padding: 10px;
        border-radius: 5px 0 0 5px;
        border: none;
        width: 350px;
        background-color: #1b1a1a;
        color: white;
      }
      .footer-email button {
        padding: 10px;
        border-radius: 0 5px 5px 0;
        border: none;
        background-color: #d9b909;
        cursor: pointer;
        color: white;
      }
      .footer-email button:hover {
        background-color: #b8a207;
      }

      .footer-right {
        width: 250px;
        background-color: #1b1a1a;
        padding: 20px;
        text-align: center;
        border-radius: 10px;
        flex-shrink: 0;
      }
      .footer-right h1 {
        font-size: 22px;
        color: white;
        margin-bottom: 20px;
      }
      .footer-right button {
        width: 100%;
        height: 50px;
        margin-bottom: 10px;
        border: none;
        border-radius: 5px;
        background-color: #d9b909;
        cursor: pointer;
      }
      .footer-right h3,
      .footer-right p {
        color: gray;
        margin: 5px 0;
      }

      /* Copyright */
      .footer-copyright h4 {
        color: gray;
        font-size: 14px;
        margin-top: 5px;
      }

      @media (max-width: 1024px) {
        .footer-container {
          flex-direction: column;
          align-items: flex-start;
          margin: 0px;
          width: 100%;
          max-width: 100%;
        }
        .right-side-image {
          display: flex;
          justify-content: center;
        }
        .right-side-image img {
          height: 500px;
        }
        .footer-right {
          margin-top: 20px;
          width: 100%;
        }
        .footer-left {
          max-width: 100%;
        }
        .footer-email input[type="email"] {
          width: 70%;
        }
        .footer-top {
          flex-direction: column;
          gap: 30px;
        }
      }
      @media (max-width: 730px) {
        .right-side-image img {
          display: none;
        }
        .footer-container {
          top: 0px;
          max-width: 100%;
        }
      }

      /* header of php  */

      .header-main-page {
        background-color: black;
        width: 100%;
        min-height: 100vh;
      }

      .header-main-container {
        display: flex;
        flex-wrap: wrap;
      }

      /* LEFT BOX */
      .header-box1 {
        border-bottom: 1px solid #706f6f56;
        width: 15%;
        min-width: 200px;
        height: 100vh;
        padding-bottom: 20px;
      }

      .cmpy-icon {
        background-color: gray;
        width: 150px;
        height: 100px;
        text-align: center;
        margin: 20px auto;
      }

      .section-1,
      .section-2 {
        color: white;
        padding: 30px 0px 0px 50px;
      }

      .follow-us,
      .small-box-link {
        color: white;
      }

      .follow-us li,
      .small-box-link li {
        list-style-type: none;
        margin: 5px 0;
      }

      .follow-us li a,
      .small-box-link li a {
        color: white;
        font-size: 16px;
        text-decoration: none;
      }

      /* CENTER BOX */
      .header-box2 {
        border: 1px solid #706f6f56;
        border-bottom: 1px solid #706f6f56;
        width: 35%;
        min-width: 300px;
        height: 100vh;
        padding: 100px 0 0 0;
        color: white;
      }

      .center-box {
        color: gray;
      }

      .center-box li {
        list-style-type: none;
        margin: 7px 0;
        border-bottom: 1px solid #706f6f56;
        padding: 20px 0 20px 30px;
        transition: all 0.3s ease;
      }

      .center-box li:hover {
        color: #2a5c2c;
        text-shadow: 0 0 10px rgba(212, 255, 0, 0.7);
        transform: translateX(5px);
      }

      .center-box li a {
        color: white;
        font-size: 28px;
        text-decoration: none;
        display: block;
        transition: all 0.3s ease;
      }

      /* RIGHT BOX */
      .header-box3 {
        width: 25%;
        min-width: 250px;
        height: 100vh;
        color: white;
        padding: 40px;
      }

      .get-touch {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
      }

      .get-touch div span {
        font-size: 19px;
        font-weight: 600;
      }

      .fa-xmark {
        border: 1px solid #706f6f56;
        padding: 12px;
        font-size: 24px;
      }

      .header-box3 p {
        color: gray;
        margin-bottom: 10px;
      }

      /* RIGHT SHAPES */
      .right-shapes {
        width: 25%;
        height: 100vh;
        background: linear-gradient(180deg, #021a0f, #000);
        position: relative;
        overflow: hidden;
      }

      .circle {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(
          circle,
          rgba(212, 255, 0, 0.6),
          transparent 70%
        );
        animation: float 8s infinite ease-in-out alternate;
      }

      .circle1 {
        width: 200px;
        height: 200px;
        top: 20%;
        left: 30%;
      }
      .circle2 {
        width: 300px;
        height: 300px;
        bottom: 15%;
        right: 20%;
        background: radial-gradient(
          circle,
          rgba(42, 92, 44, 0.6),
          transparent 70%
        );
      }
      .circle3 {
        width: 150px;
        height: 150px;
        bottom: 40%;
        left: 10%;
      }

      @keyframes float {
        from {
          transform: translateY(0) scale(1);
        }
        to {
          transform: translateY(-20px) scale(1.05);
        }
      }

      @media (max-width: 1200px) {
        .header-main-container {
          flex-wrap: wrap;
        }

        .header-box1,
        .header-box2,
        .header-box3,
        .right-shapes {
          width: 50%;
          height: auto;
          border: none;
          padding: 20px;
        }

        .center-box li a {
          font-size: 24px;
        }
      }

      @media (max-width: 768px) {
        .header-main-container {
          flex-direction: column;
          align-items: center;
        }

        .header-box1,
        .header-box2,
        .header-box3,
        .right-shapes {
          width: 100%;
          height: auto;
          text-align: center;
        }

        .section-1,
        .section-2 {
          padding: 20px 0;
        }

        .center-box li {
          padding: 15px 0;
        }

        .center-box li a {
          font-size: 22px;
        }

        .get-touch {
          flex-direction: column;
          align-items: center;
          gap: 10px;
        }

        .right-shapes {
          display: none; /* optional: hide animation on mobile for speed */
        }
      }

      @media (max-width: 480px) {
        .center-box li a {
          font-size: 18px;
        }
      }

      .counter-section {
        background: radial-gradient(circle at top left, #061306, #000);
        padding: 90px 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 30px;
      }

      .counter-card {
        background: linear-gradient(160deg, #0a120a, #1a2b1a);
        border-radius: 20px;
        padding: 35px 28px;
        text-align: center;
        color: #fff;
        border: 1px solid rgba(186, 255, 120, 0.15);
        box-shadow: inset 0 0 12px rgba(186, 255, 120, 0.05),
          0 4px 10px rgba(0, 0, 0, 0.6);
        transition: all 0.4s ease;
        flex: 1 1 220px;
        max-width: 280px;
        position: relative;
        overflow: hidden;
      }

      .counter-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0%;
        height: 3px;
        background: linear-gradient(90deg, #baff6d, #73ffc8);
        transition: width 0.4s ease, left 0.4s ease;
        transform: translateX(-50%);
      }

      .counter-card:hover::after {
        width: 80%;
      }

      .counter-card:hover {
        transform: translateY(-7px) scale(1.03);
        border-color: rgba(186, 255, 120, 0.3);
        box-shadow: 0 10px 25px rgba(186, 255, 120, 0.15);
      }

      .counter-card h4 {
        font-size: 1rem;
        font-weight: 600;
        color: #caff88;
        margin-bottom: 10px;
        letter-spacing: 0.6px;
      }

      .counter-card h2 {
        font-size: 2.6rem;
        font-weight: 700;
        color: #e6ffb5;
        color: #d9b909;
        margin-bottom: 12px;
        transition: color 0.3s ease;
      }

      .counter-card:hover h2 {
        color: #d0ff73;
      }

      .counter-card p {
        font-size: 0.95rem;
        color: #a0a0a0;
        margin-top: 10px;
        transition: color 0.3s ease;
      }

      .counter-card:hover p {
        color: #e0e0e0;
      }

      @media (max-width: 768px) {
        .counter-section {
          flex-direction: column;
          padding: 60px 20px;
        }
        .counter-card {
          width: 100%;
          max-width: 340px;
        }
      }

      /* ico main  */

      .ico-main {
        background: linear-gradient(135deg, #2a5c2c, #0d1f0d);
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        padding: 40px 50px 50px 50px;
        position: relative;
        overflow: hidden;
      }

      .ico-main::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        width: 400px;
        height: 400px;
        background: rgba(42, 92, 44, 0.637);
        top: 300px;
        right: 50px;
      }

      .ico-main::before {
        content: "";
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        width: 350px;
        height: 350px;
        background: rgba(255, 215, 0, 0.25);
        left: 100px;
      }

      .ico-container {
        width: 50%;
        padding: 50px;
        text-align: center;
        position: relative;
        z-index: 1; /* keeps text above background effects */
      }

      .ico-container h1 {
        font-size: 3rem;
        font-weight: 600;
      }

      .ico-container .blockchain {
        color: #d9b909;
      }

      .ico-container p {
        color: gray;
        margin: 10px 0 40px 0;
        font-size: 1.2rem;
        font-weight: 500;
        line-height: 1.6;
      }

      .ico-container button {
        background-color: #d9b909;
        color: white;
        font-size: 17px;
        border: none;
        padding: 13px 36px;
        clip-path: polygon(8% 0, 100% 0, 92% 100%, 0% 100%);
        cursor: pointer;
        transition: all 0.3s ease;
      }

      .ico-container button:hover {
        border: 2px solid #d9b909;
        background-color: black;
      }

      /* 🌐 Responsive Section */

      /* Tablets (up to 992px) */
      @media (max-width: 992px) {
        .ico-container {
          width: 70%;
          padding: 40px 20px;
        }

        .ico-container h1 {
          font-size: 2.3rem;
        }

        .ico-container p {
          font-size: 1rem;
        }
      }

      /* Mobiles (up to 600px) */
      @media (max-width: 600px) {
        .ico-main {
          padding: 30px 20px;
        }

        .ico-container {
          width: 100%;
          padding: 20px;
        }

        .ico-container h1 {
          font-size: 1.8rem;
        }

        .ico-container p {
          font-size: 0.9rem;
        }

        .ico-container button {
          font-size: 15px;
          padding: 10px 28px;
        }

        .ico-main::before,
        .ico-main::after {
          display: none; /* hide blur effects for smaller screens */
        }
      }

      /* services of blockchain  */

      .service-main {
        background-color: #131212;
        width: 100%;
        padding: 100px;
        color: white;
      }

      .service-heading-cont {
        text-align: center;
        margin-bottom: 50px;
      }
      .service-heading-cont h3 {
        border: 2px solid transparent;
        border-image: linear-gradient(90deg, green, yellow) 1;
        display: inline-block;
        padding: 5px 8px;
        margin-bottom: 10px;
      }

      .service-heading-cont h1 {
        font-size: 2.5rem;
        font-weight: bold;
        background: linear-gradient(90deg, #2a5c2c, #d9b909, #2a5c2c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% auto;
        animation: gradientMove 3s linear infinite;
      }

      @keyframes gradientMove {
        0% {
          background-position: 0% 50%;
        }
        100% {
          background-position: 100% 50%;
        }
      }

      .service-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 40px;
      }

      .service-box {
        width: 25%;
        min-width: 280px;
        height: auto;
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 30px;
        padding: 40px;
        border-radius: 15px;
        color: #fff;
        text-align: center;
        background: linear-gradient(
          135deg,
          rgba(255, 255, 255, 0.02) 25%,
          transparent 25%,
          transparent 50%,
          rgba(255, 255, 255, 0.02) 50%,
          rgba(255, 255, 255, 0.02) 75%,
          transparent 75%,
          transparent
        );
        background-image: linear-gradient(
            rgba(255, 255, 255, 0.04) 1px,
            transparent 1px
          ),
          linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        animation: float 6s ease-in-out infinite;
      }

      .service-box:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 2px 3px 6px rgba(42, 92, 44, 0.5),
          0 0 10px rgba(217, 185, 9, 0.4);
      }

      @keyframes float {
        0%,
        100% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-6px);
        }
      }

      .service-box::before {
        content: "";
        position: absolute;
        top: -30%;
        left: -30%;
        width: 160%;
        height: 160%;
        background: radial-gradient(
          circle,
          rgba(217, 186, 9, 0.158),
          transparent 60%
        );
        z-index: 0;
      }

      .service-box img {
        z-index: 1;
        position: relative;
      }

      .service-box h2 {
        margin: 15px 0;
        font-weight: 700;
        position: relative;
        z-index: 1;
      }

      .service-box p {
        color: gray;
        position: relative;
        z-index: 1;
        line-height: 1.5;
      }

      .service-box button {
        border: none;
        font-size: 14px;
        color: #d9b909;
        margin-top: 15px;
        padding: 7px;
        border-radius: 6px;
        background: transparent;
        transition: 0.3s ease;
        cursor: pointer;
        position: relative;
        z-index: 1;
      }

      .service-box i {
        margin-left: 8px;
        transition: transform 0.3s ease;
      }

      .service-box:hover i {
        transform: translateX(5px);
      }

      .service-box button:hover {
        box-shadow: 0 0 3px #d9b909, 0 0 7px #2a5c2c;
      }

      .big-bold {
        border: 2px solid #d9b909;
      }

      .none-br {
        border: 1px solid rgba(255, 255, 255, 0.1);
      }

      /* 🌐 Responsive Section */

      /* Tablets */
      @media (max-width: 992px) {
        .service-main {
          padding: 70px 50px;
        }

        .service-box {
          width: 45%;
          padding: 30px;
        }

        .service-heading-cont h1 {
          font-size: 2rem;
        }
      }

      /* Mobiles */
      @media (max-width: 600px) {
        .service-main {
          padding: 50px 20px;
        }

        .service-box {
          width: 100%;
          padding: 25px;
        }

        .service-heading-cont h1 {
          font-size: 1.8rem;
        }

        .service-heading-cont h3 {
          font-size: 1rem;
        }

        .service-box p {
          font-size: 0.9rem;
        }
      }

      /* statics of blockchain  */

      .statics-main {
        width: 100%;
        min-height: 30rem;
        background-image: url(blackbit-images/cubicgreen.png);
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        padding: 50px 20px;
      }
      .statics-main::before {
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(
          to bottom,
          rgba(40, 92, 40, 0.459),
          rgba(0, 0, 0, 0.9)
        );
        top: 0;
        left: 0;
        z-index: 1;
      }

      .data-box,
      .data-box2 {
        position: relative;
        z-index: 2;
        color: white;
        padding: 20px;
        flex: 1 1 400px;
        max-width: 600px;
        text-align: left;
      }

      .data-box h3 {
        color: #d9b909;
        margin-bottom: 10px;
      }

      .data-box h1 {
        font-size: clamp(1.5rem, 3vw, 3rem);
        line-height: 1.3;
        color: white;
      }

      .data-box2 {
        text-align: center;
      }

      .data-no {
        font-size: clamp(3rem, 8vw, 6rem);
        color: white;
      }

      .data-box2 h2 {
        color: #d9b909;
        margin-top: 10px;
        font-size: clamp(1rem, 2vw, 1.5rem);
      }

      @media (max-width: 768px) {
        .statics-main {
          flex-direction: column;
          text-align: center;
          padding: 40px 20px;
        }

        .data-box,
        .data-box2 {
          max-width: 100%;
        }

        .data-box h1 {
          font-size: 1.6rem;
        }

        .data-box2 h1 {
          font-size: 2rem;
        }
      }

      /* files of blockchain  */

      .file-main {
        width: 100%;
        position: relative;
        padding: 60px 100px;
        background-color: black;
        color: white;
      }

      .file-main2 h3 {
        color: #d9b909;
        font-size: 1.2rem;
        font-weight: 600;
      }

      .file-main2 h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-top: 10px;
      }

      .file-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 50px;
        gap: 40px;
        flex-wrap: wrap;
      }

      .file-box {
        width: 20%;
        min-width: 220px;
        height: 250px;
        text-align: center;
        padding-top: 40px;
        border: 2px solid transparent;
        border-image: linear-gradient(rgb(233, 229, 12), black) 1;
        background: rgba(255, 255, 255, 0.02);
        transition: 0.3s ease-in-out;
        border-radius: 10px;
      }

      .file-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 0 15px rgba(217, 185, 9, 0.5);
        cursor: pointer;
      }

      .file-image {
        width: 100px;
        height: 100px;
        background-color: rgba(128, 128, 128, 0.2);
        border-radius: 10px;
      }

      .file-box h3 {
        margin-top: 15px;
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
      }

      /* ========== RESPONSIVE DESIGN ========== */
      @media (max-width: 1024px) {
        .file-main {
          padding: 40px 60px;
        }
        .file-box {
          width: 40%;
          height: 230px;
        }
      }

      @media (max-width: 768px) {
        .file-container {
          gap: 25px;
        }
        .file-box {
          width: 45%;
          height: 220px;
          padding-top: 30px;
        }
        .file-image {
          width: 80px;
          height: 80px;
        }
        .file-main2 h1 {
          font-size: 1.6rem;
        }
      }

      @media (max-width: 480px) {
        .file-main {
          padding: 30px 20px;
        }
        .file-container {
          flex-direction: column;
          align-items: center;
          gap: 20px;
        }
        .file-box {
          width: 80%;
          height: 200px;
        }
        .file-main2 h3 {
          font-size: 1rem;
        }
        .file-main2 h1 {
          font-size: 1.4rem;
        }
        .file-box h3 {
          font-size: 1rem;
        }
      }

      /* latest news of blockchain  */

      .latest-news {
        color: #fff;
        background: #000;
        position: relative;
        padding: 100px 50px;
        z-index: 1;
        overflow: hidden;
      }

      .latest-news::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
            circle at 20% 30%,
            rgba(5, 153, 5, 0.15),
            transparent 60%
          ),
          radial-gradient(
            circle at 80% 70%,
            rgba(255, 215, 0, 0.15),
            transparent 60%
          );
        z-index: 0;
      }

      .subtitle {
        color: #d4c32f;
        text-transform: uppercase;
        font-size: 1rem;
        margin-bottom: 5px;
        position: relative;
        z-index: 1;
      }

      .title {
        font-size: 2rem;
        margin-bottom: 40px;
        position: relative;
        z-index: 1;
      }

      .news-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        position: relative;
        z-index: 1;
      }

      .news-box {
        padding: 20px;
        background: rgba(0, 0, 0, 0.7);
        border-left: 4px solid #0f0;
        border-radius: 10px;
        transition: all 0.3s ease;
      }

      .news-box:hover {
        transform: translateY(-10px) scale(1.02);
      }

      .news-box .tag {
        color: #d4c32f;
        font-size: 0.9rem;
        font-weight: bold;
        margin-bottom: 7px;
        display: inline-block;
      }

      .news-box h3 {
        margin: 15px 0;
        font-size: 1.1rem;
      }

      .news-box p {
        font-size: 0.95rem;
        color: #ccc;
        line-height: 1.5;
      }

      .news-box .date {
        font-size: 0.85rem;
        color: #888;
        margin-top: 15px;
        display: block;
      }

      /* ========== RESPONSIVE ========== */

      /* Tablets */
      @media (max-width: 992px) {
        .news-grid {
          grid-template-columns: 1fr;
          gap: 25px;
        }
      }

      /* Mobile */
      @media (max-width: 600px) {
        .latest-news {
          padding: 50px 20px;
        }
        .title {
          font-size: 1.6rem;
        }
        .subtitle {
          font-size: 0.85rem;
        }
        .news-box h3 {
          font-size: 1rem;
        }
        .news-box p {
          font-size: 0.9rem;
        }
        .news-box .date {
          font-size: 0.8rem;
        }
      }

      /* landing page of blockchain  */

      .blockchain-main {
        width: 100%;
        min-height: 60rem;
        background-image: url(blackbit-images/dotwaves.jpeg);
        background-position: center center;
        background-size: cover;
        position: relative;
        padding: 50px 100px;
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .blockchain-main::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
          90deg,
          rgba(0, 0, 0, 0.507),
          rgba(0, 0, 0, 0.521)
        );
        z-index: 0;
      }

      .blockchain-container {
        display: flex;
        justify-content: space-between;
        width: 100%;
        max-width: 1200px;
        z-index: 1;
        gap: 50px;
      }

      /* LEFT SIDE */
      .blockchain-left {
        flex: 1;
      }

      .blockchain-left h1 {
        font-size: 3.5rem;
        line-height: 1.2;
        margin-bottom: 20px;
        color: white;
      }

      .blockchain {
        font-size: 4rem;
        font-weight: bold;
        background: linear-gradient(90deg, #2a5c2c, #d9b909, #2a5c2c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% auto;
        animation: shine 2s linear infinite;
      }

      @keyframes shine {
        to {
          background-position: 200% center;
        }
      }

      .blockchain-left p {
        color: #ccc;
        margin-bottom: 30px;
        max-width: 480px;
      }

      .btn-group {
        display: flex;
        gap: 20px;
      }

      .home-btn1,
      .home-btn2 {
        padding: 14px 28px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        clip-path: polygon(8% 0, 100% 0, 92% 100%, 0% 100%);
        transition: all 0.3s ease;
      }

      .home-btn1 {
        background: linear-gradient(135deg, #2a5c2c, #d9b909);
        color: #000;
      }

      .home-btn1:hover {
        background: linear-gradient(135deg, #d9b909, #2a5c2c);
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 0 15px rgba(217, 185, 9, 0.6);
      }

      .home-btn2 {
        border: 2px solid #d9b909;
        color: #d9b909;
      }

      .home-btn2:hover {
        background: #d9b909;
        color: #000;
      }

      /* RIGHT SIDE */
      .blockchain-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 30px;
        align-items: center;
      }

      /* ICO CARD */
      .blockchain-card {
        width: 100%;
        max-width: 360px;
        padding: 30px;
        border-radius: 16px;
        text-align: center;
        background: linear-gradient(180deg, #0a0f0a, #1c291c);
        color: white;
        animation: float 6s ease-in-out infinite;
      }

      .blockchain-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
          45deg,
          rgba(217, 185, 9, 0.1) 0,
          rgba(217, 185, 9, 0.1) 2px,
          transparent 2px,
          transparent 6px
        );
        opacity: 0.4;
        pointer-events: none;
        border-radius: 16px;
      }

      @keyframes float {
        0% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-10px);
        }
        100% {
          transform: translateY(0);
        }
      }

      .blockchain-card h3 {
        color: #2a5c2c;
        margin-bottom: 10px;
        font-weight: bold;
      }
      .blockchain-card p {
        margin-bottom: 20px;
        color: #ccc;
      }
      .blockchain-card button {
        width: 100%;
        height: 40px;
        margin-bottom: 15px;
        border: none;
        background: #d9b909;
        color: #000;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
      }
      .blockchain-card button:hover {
        background: #2a5c2c;
        color: #fff;
      }
      .card-worth {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
      }
      .card-visa img {
        margin: 0 10px;
      }

      /* SMALL INFO CARDS */
      .info-cards {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        width: 100%;
      }

      .info-cards .card {
        border: 1px solid rgba(217, 185, 9, 0.3);
        border-radius: 12px;
        padding: 20px 30px;
        min-width: 120px;
        text-align: center;
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: rgba(0, 0, 0, 0.3);
      }

      .info-cards .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
      }

      .info-cards .card h4 {
        font-size: 2.5rem;
        font-weight: bold;
        color: #d9b909;
        margin-bottom: 8px;
      }

      .info-cards .card p {
        color: #ccc;
        font-size: 0.9rem;
      }
      .info-cards2 button {
        border: 1px solid #d9b909;
        color: #d9b909;
        padding: 8px;
        border-radius: 10px;
        font-size: 13px;
        margin-top: 10px;
        cursor: pointer;
        background: none;
      }

      /* Center effect */
      .center-change {
        position: relative;
      }
      .center-change::before {
        content: "";
        position: absolute;
        top: -20%;
        left: -5%;
        width: 120%;
        height: 120%;
        background: radial-gradient(
          circle,
          rgba(217, 185, 9, 0.274),
          transparent 50%
        );
        z-index: 0;
        border-radius: 12px;
      }

      /* RESPONSIVE */
      @media (max-width: 1200px) {
        .blockchain-container {
          flex-direction: column;
          align-items: center;
          gap: 40px;
        }
        .blockchain-left,
        .blockchain-right {
          width: 100%;
          align-items: center;
          text-align: center;
        }
        .blockchain-card {
          margin: 0 auto;
        }
      }

      @media (max-width: 768px) {
        .blockchain-left h1 {
          font-size: 2.5rem;
        }
        .blockchain {
          font-size: 3rem;
        }
        .btn-group {
          flex-direction: column;
          gap: 10px;
        }
      }

      @media (max-width: 480px) {
        .blockchain-left h1 {
          font-size: 2rem;
        }
        .blockchain {
          font-size: 2.5rem;
        }
        .home-btn1,
        .home-btn2 {
          width: 100%;
        }
        .info-cards {
          flex-direction: column;
        }
      }
    </style>
  </head>
  <body>
    <!-- Blockchain Section -->
    <div class="blockchain-main">
      <div class="blockchain-container">
        <!-- LEFT SIDE -->
        <div class="blockchain-left">
          <h1>
            Explore <span class="blockchain">Blockchain</span> endless Potential
          </h1>
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum
            eaque quo cum veritatis quis molestias quae beatae corrupti
            molestiae nulla?
          </p>
          <div class="btn-group">
            <button class="home-btn1">Create free account</button>
            <button class="home-btn2">See result</button>
          </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="blockchain-right">
          <div class="blockchain-card">
            <h3>ICO Ends in</h3>
            <p>Time is up, Sorry</p>
            <button>BUY STMX TOKENS</button>
            <div class="card-worth">
              <div>
                <h3>$33,564,367</h3>
                <span>Worth of STMX</span>
              </div>
              <div>
                <h3>2,981</h3>
                <span>BTC Raised</span>
              </div>
            </div>
            <div class="card-visa">
              <img src="blackbit-images/visa.png" width="50" height="50" />
              <img src="blackbit-images/visa.png" width="50" height="50" />
              <img src="blackbit-images/visa.png" width="50" height="50" />
            </div>
          </div>

          <div class="info-cards">
            <div class="card center-change">
              <h4>1.2M+</h4>
              <p>Active Users</p>
            </div>
            <div class="card info-cards2">
              <h4>5.8B+</h4>
              <p>Transactions</p>
              <button>BUY TOKENS</button>
            </div>
            <div class="card center-change">
              <h4>120+</h4>
              <p>Global Partners</p>
            </div>
          </div>
        </div>
        
      </div>
    </div>

    <!-- <div class="latest-news">
      <h4 class="subtitle">IN THE WORLD</h4>
      <h2 class="title">Latest News</h2>

      <div class="news-grid">
        <div class="news-box">
          <span class="tag">cryptocurrency</span>
          <h3>New Trends in UI/UX Design World integration</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
          <span class="date">August, 25 2025</span>
        </div>

        <div class="news-box">
          <span class="tag">cryptocurrency</span>
          <h3>New Trends in UI/UX Design World integration</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
          <span class="date">August, 25 2025</span>
        </div>

        <div class="news-box">
          <span class="tag">cryptocurrency</span>
          <h3>New Trends in UI/UX Design World integration</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
          <span class="date">August, 25 2025</span>
        </div>

        <div class="news-box">
          <span class="tag">cryptocurrency</span>
          <h3>New Trends in UI/UX Design World integration</h3>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
          <span class="date">August, 25 2025</span>
        </div>
      </div>
    </div> -->

    <!-- <div class="file-main">
      <div class="file-main2">
        <h3>OUR FILE</h3>
        <h1>Documents</h1>
      </div>

      <div class="file-container">
        <div class="file-box">
          <img
            src="blackbit-images/folder.png"
            alt="folder"
            class="file-image"
          />
          <h3>Terms & Conditions</h3>
        </div>
        <div class="file-box">
          <img
            src="blackbit-images/folder.png"
            alt="folder"
            class="file-image"
          />
          <h3>White Papers</h3>
        </div>
        <div class="file-box">
          <img
            src="blackbit-images/folder.png"
            alt="folder"
            class="file-image"
          />
          <h3>Privacy Policy</h3>
        </div>
        <div class="file-box">
          <img
            src="blackbit-images/folder.png"
            alt="folder"
            class="file-image"
          />
          <h3>Business Profile</h3>
        </div>
      </div>
    </div> -->

    <!-- <div class="statics-main">
      <div class="data-box">
        <h3>STATISTIC DATA</h3>
        <h1>
          The Cryptoland platform is the most optimal solution for all involved
        </h1>
      </div>
      <div class="data-box2">
        <h1><span class="data-no">452</span> $ bln.</h1>
        <h2>World labour market</h2>
      </div>
    </div> -->

    <!-- <div class="service-main">
      <div class="service-heading-cont">
        <div>
          <h3>SERVICES</h3>
          <h1>Why it needs?</h1>
        </div>
      </div>

      <div class="service-container">
        <div class="service-box">
          <img
            src="blackbit-images/digital-money.png"
            width="100"
            height="100"
            alt="Digital Money"
          />
          <h2>Cryptoland App</h2>
          <p>
            Asiatic glassfish pilchard and the sandburrower, orangestriped
            triggerfish hamlet Molly Miller trunkfish spiny.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>

        <div class="service-box big-bold">
          <img
            src="blackbit-images/cryptocurrency.png"
            width="100"
            height="100"
            alt="Mining Service"
          />
          <h2>Mining Service</h2>
          <p>
            Spend real fights effective anything extra by leading. Mouthwatering
            leading how real formula also.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>

        <div class="service-box">
          <img
            src="blackbit-images/digital-money.png"
            width="100"
            height="100"
            alt="Blockchain"
          />
          <h2>Blockchain</h2>
          <p>
            Clownfish catfish antenna codlet alfonsino squirrelfish deepwater
            flathead sea lamprey. Bombay duck.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>
      </div>

      <div class="service-container">
        <div class="service-box">
          <img
            src="blackbit-images/cryptocurrency.png"
            width="100"
            height="100"
            alt="Exchange"
          />
          <h2>Exchange</h2>
          <p>
            Barbelless catfish pelican gulper candlefish thornfish Gulf menhaden
            ribbonbearer riffle dace black.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>

        <div class="service-box big-bold none-br">
          <img
            src="blackbit-images/digital-money.png"
            width="100"
            height="100"
            alt="General Ecosystem"
          />
          <h2>General ecosystem</h2>
          <p>
            Surf sardine mooneye, sawtooth eel trout-perch, Death Valley pupfish
            zebra tilapia medaka golden shiner.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>

        <div class="service-box">
          <img
            src="blackbit-images/cryptocurrency.png"
            width="100"
            height="100"
            alt="Fraud Protection"
          />
          <h2>Protection against fraud</h2>
          <p>
            Ragfish squarehead catfish bristlenose catfish golden loach
            springfish: triplespine nase trench deepwater stingray.
          </p>
          <button>View more <i class="fa-solid fa-arrow-right"></i></button>
        </div>
      </div>
    </div> -->

    <!-- <div class="ico-main">
      <div class="ico-container">
        <h1>
          <span class="blockchain">Cryptoland</span> Theme is the best for your
          ICO
        </h1>
        <p>
          Kafue pike yellow weaver leatherjacket peacock flounder yellowtail
          kingfish bluegill plunderfish eelpout mustache triggerfish.
          Upside-down catfish electric catfish prickleback tang sheepshead
          minnow pygmy sunfish. Bonytail chub yellowtail kingfish weeverfish,
          flat loach morid cod threespine stickleback. Alewife river shark
          plaice halfmoon, Oriental loach velvetfish freshwater herring Asian
          carps rough scad. Eel-goby lemon shark rivuline Sacramento blackfish
          arrowtooth Red whalefish.
        </p>
        <button>Watch Video</button>
      </div>
    </div> -->

    <!-- <div class="counter-section">
      <div class="counter-card">
        <h4>Reduced</h4>
        <h2>55%</h2>
        <p>Customer care costs</p>
      </div>

      <div class="counter-card">
        <h4>Boosted</h4>
        <h2>100%</h2>
        <p>Demand generation</p>
      </div>

      <div class="counter-card">
        <h4>Work hours</h4>
        <h2>13 days</h2>
        <p>Service desk decrease</p>
      </div>

      <div class="counter-card">
        <h4>Lowered</h4>
        <h2>20%</h2>
        <p>Help desk tickets</p>
      </div>
    </div> -->

    <!-- <div class="full-footer">
      <div class="right-side-image">
        <div>
          <img src="blackbit-images/teamwork.jpg" />
        </div>
      </div>
      <div class="footer-container">
        <div class="footer-left">
          <div class="footer-top">
            <div class="footer-about">
              <div class="footer-logo-text">
                <div class="footer-logo"></div>
                <p>
                  Leading company in software development & educational
                  solutions.
                </p>
                <div class="footer-icons-group">
                  <i class="fa-brands fa-facebook-f footer-icon"></i>
                  <i class="fa-brands fa-instagram footer-icon"></i>
                  <i class="fa-brands fa-linkedin footer-icon"></i>
                  <i class="fa-brands fa-twitter footer-icon"></i>
                </div>
              </div>
            </div>

            <div class="footer-about">
              <h2>Contact Us</h2>
              <h3>+91 33221 44556</h3>
              <h4>info@Blackbit-Tech.co.UK</h4>
            </div>
            <div class="footer-about">
              <h2>Quick Links</h2>
              <ul>
                <li>Home</li>
                <li>About Us</li>
                <li>Portfolio</li>
                <li>Contact</li>
              </ul>
            </div>
          </div>

          <div class="footer-bottom">
            <div class="footer-email">
              <form>
                <input type="email" placeholder="Enter your email" />
                <button type="submit">
                  <i class="fa-solid fa-paper-plane"></i>
                </button>
              </form>
            </div>

            <div class="footer-copyright">
              <h4>
                &copy; 2024 | All rights reserved by BlackBit Technologies LTD
              </h4>
            </div>
          </div>
        </div>

        <div class="footer-right">
          <div class="project-box">
            <h1>Have a project in mind?</h1>
            <button>Contact Us</button>
            <h3>09:00 AM - 06:30 PM</h3>
            <p>Monday - Friday</p>
          </div>
        </div>
      </div>
    </div> -->
    <!-- header of php  -->

    <!-- <div class="header-main-page">
      <div class="header-main-container">
      

        <div class="header-box1">
          <div class="section-1">
            <div class="cmpy-icon">
              <a href="home.php"></a>
            </div>
          </div>
          <div class="section-1">
            <h3>Follow us</h3>
            <ul class="follow-us">
              <li><a href="#">Dribble </a></li>
              <li><a href="#">Behance</a></li>
              <li><a href="#">Instagram</a></li>
              <li><a href="#">Facebook</a></li>
              <li><a href="#">Twitter</a></li>
            </ul>
          </div>

          <div class="section-2">
            <ul class="small-box-link">
              <li><a href="home.php">Home</a></li>
              <li><a href="aboutus.php">ABOUT US</a></li>
              <li><a href="portfolio.php">OUR PORTFOLIO</a></li>
              <li><a href="blockchain.php">BLOCKCHAIN</a></li>
              <li><a href="ai&ml.php">AI/ML</a></li>
              <li><a href="agentic.php">AGENTIC AI</a></li>
              <li><a href="contact.php">CONTACT US</a></li>
            </ul>
          </div>
        </div>

       

        <div class="header-box2">
          <ul class="center-box">
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.php">ABOUT US</a></li>
            <li><a href="blockchain.php">BLOCKCHAIN</a></li>
            <li><a href="ai&ml.php">AI/ML</a></li>
            <li><a href="agentic.php">AGENTIC AI</a></li>
            <li><a href="portfolio.php">OUR PORTFOLIO</a></li>
            <li><a href="contact.php">CONTACT US</a></li>
          </ul>
        </div>

        <div class="header-box3">
          <div class="get-touch">
            <div>
              <span>Get in Touch</span>
            </div>
            <div>
              <a href="home.php"> <i class="fa-solid fa-xmark"></i></a>
            </div>
          </div>
          <p>+91 22233 44455</p>
          <p>info @anmolgujjar.uk</p>
          <p>
            Miran tower,E331, Phase 8B, Industrial Area, Sector 74, Sahibzada
            Ajit Singh Nagar, Punjab 160055
          </p>
        </div>

        <div class="right-shapes">
          <div class="circle circle1"></div>
          <div class="circle circle2"></div>
          <div class="circle circle3"></div>
        </div>
      </div>
    </div> -->
  </body>
</html>
