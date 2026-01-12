<?php
/**
 * Template Name: Flutter Development Cusdtom Page
 */
get_header();
?>
<style>
    /* Reset and Base Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

::-webkit-scrollbar {
  display: none;
}

body {
  font-family: "Inter", sans-serif !important;
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Preserve Font Awesome icons */
.fa,
.fas,
.far,
.fal,
.fab {
  font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
}

/* Body Background */
.body-gradient {
  background: linear-gradient(135deg, #0f172a 0%, #134e4a 50%, #1e3a8a 100%);
  min-height: 100vh;
}

/* Container */
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding-left: 1rem;
  padding-right: 1rem;
}

@media (min-width: 640px) {
  .container {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
  }
}

@media (min-width: 1024px) {
  .container {
    padding-left: 2rem;
    padding-right: 2rem;
  }
}

/* Hero Section */
.hero-section {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
}

.hero-bg {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, #0f172a 0%, #134e4a 50%, #1e3a8a 100%);
  opacity: 0.9;
}

.hero-radial-bg {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: radial-gradient(
    circle at center,
    rgba(0, 255, 255, 0.1) 0%,
    transparent 100%
  );
  animation: pulse 2s infinite;
}

.hero-content {
  position: relative;
  z-index: 10;
  padding-top: 5rem;
  padding-bottom: 5rem;
}

.hero-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  width: 100%;
  max-width: 1152px;
  margin: 0 auto;
}

.hero-text {
  width: 100%;
  margin-bottom: 1.5rem;
}

.hero-title {
  font-size: 2.25rem;
  font-weight: 700;
  line-height: 1.25;
  margin-bottom: 1.5rem;
}

@media (min-width: 640px) {
  .hero-title {
    font-size: 3rem;
  }
}

@media (min-width: 1024px) {
  .hero-title {
    font-size: 3.75rem;
  }
}

.hero-title-gradient {
  background: linear-gradient(to right, #ffffff 0%, #5eead4 50%, #93c5fd 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  color: transparent;
}

.hero-description {
  font-size: 1.125rem;
  color: #d1d5db;
  line-height: 1.625;
  max-width: 768px;
  margin: 0 auto;
}

@media (min-width: 640px) {
  .hero-description {
    font-size: 1.25rem;
  }
}

.hero-cta-section {
  margin-top: 2.5rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1.5rem;
  width: 100%;
}

@media (min-width: 640px) {
  .hero-cta-section {
    gap: 2rem;
  }
}

/* Primary Button */
.primary-btn {
  position: relative;
  padding: 1rem 2rem;
  background: linear-gradient(to right, #14b8a6, #3b82f6);
  border-radius: 0.75rem;
  color: white;
  font-weight: 600;
  overflow: hidden;
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.primary-btn:hover {
  box-shadow: 0 10px 25px rgba(20, 184, 166, 0.2);
}

.btn-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(100%);
  transition: transform 0.3s ease;
}

.primary-btn:hover .btn-overlay {
  transform: translateY(0);
}

.btn-content {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.btn-arrow {
  transition: transform 0.2s ease;
}

.primary-btn:hover .btn-arrow {
  transform: translateX(0.25rem);
}

/* Social Proof */
.social-proof {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

@media (min-width: 640px) {
  .social-proof {
    flex-direction: row;
    gap: 1.5rem;
  }
}

.avatar-stack {
  display: flex;
  margin-left: -0.75rem;
}

.avatar {
  width: 2.5rem;
  height: 2.5rem;
  border-radius: 50%;
  border: 2px solid #134e4a;
  transition: transform 0.3s ease;
}

@media (min-width: 640px) {
  .avatar {
    width: 3rem;
    height: 3rem;
  }
}

.avatar:hover {
  transform: scale(1.1);
}

.rating-info {
  text-align: center;
}

@media (min-width: 640px) {
  .rating-info {
    text-align: left;
  }
}

.stars {
  display: flex;
  justify-content: center;
  gap: 0.25rem;
  margin-bottom: 0.25rem;
}

@media (min-width: 640px) {
  .stars {
    justify-content: flex-start;
  }
}

.star {
  color: #fbbf24;
  font-size: 0.875rem;
}

@media (min-width: 640px) {
  .star {
    font-size: 1rem;
  }
}

.rating-text {
  font-size: 0.875rem;
  color: #9ca3af;
}

/* Stats Section */
.stats-section {
  background: rgba(0, 0, 0, 0.3);
  padding: 2rem;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 2rem;
}

@media (min-width: 1024px) {
  .stats-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

.stat-card {
  text-align: center;
  transition: transform 0.3s ease;
}

.stat-card:hover {
  transform: scale(1.1);
}

.stat-icon {
  width: 4rem;
  height: 4rem;
  margin: 0 auto 1rem auto;
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
}

.stat-icon-teal {
  background: linear-gradient(135deg, #14b8a6, #3b82f6);
}

.stat-icon-blue {
  background: linear-gradient(135deg, #3b82f6, #8b5cf6);
}

.stat-icon-purple {
  background: linear-gradient(135deg, #8b5cf6, #ec4899);
}

.stat-icon-pink {
  background: linear-gradient(135deg, #ec4899, #ef4444);
}

.stat-icon-text {
  font-size: 1.5rem;
  color: white;
}

.stat-number {
  font-size: 1.875rem;
  font-weight: 700;
  color: white;
  margin-bottom: 0.5rem;
}

.stat-label {
  color: #d1d5db;
  font-weight: 500;
}

.flutter-technologies {
  padding: 80px 16px;
  background: linear-gradient(135deg, #0d4f4f 0%, #1e3a8a 100%);
  position: relative;
  overflow: hidden;
  min-height: 100vh;
}

.background-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: radial-gradient(
    circle at center,
    rgba(139, 69, 19, 0.1) 0%,
    transparent 100%
  );
  animation: pulse 3s ease-in-out infinite;
}

@keyframes pulse {
  0%,
  100% {
    opacity: 0.5;
  }
  50% {
    opacity: 1;
  }
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  position: relative;
  z-index: 10;
}

.section-header {
  text-align: center;
  margin-bottom: 64px;
}

.section-title {
  font-size: 3rem;
  font-weight: 700;
  margin-bottom: 24px;
  background: linear-gradient(90deg, #ffffff 0%, #c4b5fd 50%, #a5b4fc 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  color: transparent;
}

.section-description {
  font-size: 1.25rem;
  color: #d1d5db;
  max-width: 768px;
  margin: 0 auto;
}

.tech-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 24px;
}

.tech-card {
  position: relative;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(16px);
  border-radius: 16px;
  padding: 24px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  transition: all 0.3s ease;
  cursor: pointer;
}

.tech-card:hover {
  transform: scale(1.05);
  border-color: rgba(168, 85, 247, 0.5);
}

.tech-card-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: 16px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.tech-card:hover .tech-card-overlay {
  opacity: 1;
}

.tech-card-content {
  position: relative;
  z-index: 2;
}

.tech-icon {
  width: 64px;
  height: 64px;
  margin: 0 auto 16px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.tech-card:hover .tech-icon {
  transform: rotate(12deg);
}

.tech-icon i {
  font-size: 2rem;
  color: white;
}

.tech-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: white;
  margin-bottom: 8px;
  text-align: center;
}

.tech-description {
  color: #d1d5db;
  text-align: center;
  font-size: 0.875rem;
}

/* Individual card styling */
.dart-card:hover {
  border-color: rgba(168, 85, 247, 0.5);
}
.dart-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(168, 85, 247, 0.1) 0%,
    rgba(99, 102, 241, 0.1) 100%
  );
}
.dart-card .tech-icon {
  background: linear-gradient(135deg, #3b82f6 0%, #4f46e5 100%);
}

.firebase-card:hover {
  border-color: rgba(249, 115, 22, 0.5);
}
.firebase-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(249, 115, 22, 0.1) 0%,
    rgba(245, 158, 11, 0.1) 100%
  );
}
.firebase-card .tech-icon {
  background: linear-gradient(135deg, #f97316 0%, #d97706 100%);
}

.provider-card:hover {
  border-color: rgba(34, 197, 94, 0.5);
}
.provider-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(34, 197, 94, 0.1) 0%,
    rgba(20, 184, 166, 0.1) 100%
  );
}
.provider-card .tech-icon {
  background: linear-gradient(135deg, #22c55e 0%, #059669 100%);
}

.rest-card:hover {
  border-color: rgba(6, 182, 212, 0.5);
}
.rest-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(6, 182, 212, 0.1) 0%,
    rgba(59, 130, 246, 0.1) 100%
  );
}
.rest-card .tech-icon {
  background: linear-gradient(135deg, #06b6d4 0%, #2563eb 100%);
}

.sqlite-card:hover {
  border-color: rgba(16, 185, 129, 0.5);
}
.sqlite-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(16, 185, 129, 0.1) 0%,
    rgba(34, 197, 94, 0.1) 100%
  );
}
.sqlite-card .tech-icon {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.native-card:hover {
  border-color: rgba(244, 63, 94, 0.5);
}
.native-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(244, 63, 94, 0.1) 0%,
    rgba(236, 72, 153, 0.1) 100%
  );
}
.native-card .tech-icon {
  background: linear-gradient(135deg, #f43f5e 0%, #be185d 100%);
}

.graphql-card:hover {
  border-color: rgba(139, 92, 246, 0.5);
}
.graphql-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(139, 92, 246, 0.1) 0%,
    rgba(168, 85, 247, 0.1) 100%
  );
}
.graphql-card .tech-icon {
  background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}

.material-card:hover {
  border-color: rgba(245, 158, 11, 0.5);
}
.material-card .tech-card-overlay {
  background: linear-gradient(
    135deg,
    rgba(245, 158, 11, 0.1) 0%,
    rgba(249, 115, 22, 0.1) 100%
  );
}
.material-card .tech-icon {
  background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
}

/* Responsive Design */
@media (min-width: 768px) {
  .tech-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (min-width: 1024px) {
  .section-title {
    font-size: 4rem;
  }
  .tech-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

@media (max-width: 640px) {
  .flutter-technologies {
    padding: 60px 16px;
  }
  .section-title {
    font-size: 2.5rem;
  }
  .section-description {
    font-size: 1.125rem;
  }
}

/* General section styles */
.section-industries {
  padding: 5rem 1rem;
  background: linear-gradient(to bottom right, #0f172a, #0f766e, #1e3a8a);
  position: relative;
  overflow: hidden;
}

.background-effect {
  position: absolute;
  inset: 0;
  background: radial-gradient(
    circle at center,
    rgba(0, 255, 255, 0.1) 0%,
    transparent 100%
  );
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%,
  100% {
    opacity: 1;
  }
  50% {
    opacity: 0.6;
  }
}

.section-container {
  max-width: 1280px;
  margin: 0 auto;
  position: relative;
  z-index: 10;
}

.section-header {
  text-align: center;
  margin-bottom: 4rem;
}

.section-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 1.5rem;
}

.gradient-title {
  background: linear-gradient(to right, white, #5eead4, #7dd3fc);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.section-description {
  font-size: 1.25rem;
  color: #d1d5db;
  max-width: 48rem;
  margin: 0 auto;
}

/* Industries Grid */
.industries-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

@media (min-width: 768px) {
  .industries-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (min-width: 1024px) {
  .industries-grid {
    grid-template-columns: repeat(5, 1fr);
  }
}

/* Industry Card */
.industry-card {
  position: relative;
  background-color: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(12px);
  border-radius: 1rem;
  padding: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.1);
  cursor: pointer;
  transition: all 0.3s ease;
}

.industry-card:hover {
  transform: scale(1.02);
  border-color: rgba(13, 148, 136, 0.5);
}

.hover-background {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to bottom right,
    rgba(13, 148, 136, 0.1),
    rgba(59, 130, 246, 0.1)
  );
  border-radius: 1rem;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.industry-card:hover .hover-background {
  opacity: 1;
}

.card-content {
  position: relative;
  text-align: center;
}

.card-icon {
  width: 4rem;
  height: 4rem;
  margin: 0 auto 1rem;
  background: linear-gradient(to bottom right, #14b8a6, #3b82f6);
  border-radius: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.industry-card:hover .card-icon {
  transform: rotate(12deg);
}

.card-icon i {
  font-size: 1.5rem;
  color: white;
}

.card-title {
  font-size: 1.125rem;
  font-weight: bold;
  color: white;
}

#services-section {
  background: linear-gradient(to bottom right, #0f172a, #134e4a, #1e3a8a);
  padding: 5rem 1.5rem;
}

#services-section .container {
  max-width: 80rem;
  margin: 0 auto;
}

#services-section .section-header {
  text-align: center;
  margin-bottom: 4rem;
}

#services-section .section-header h2 {
  font-size: 2.25rem;
  font-weight: bold;
  margin-bottom: 1.5rem;
  background: linear-gradient(to right, #fff, #5eead4, #93c5fd);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

#services-section .section-header p {
  font-size: 1.25rem;
  color: #d1d5db;
  max-width: 48rem;
  margin: 0 auto;
}

.services-grid {
  display: grid;
  gap: 2rem;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.service-card {
  background: rgba(255, 255, 255, 0.05);
  padding: 2rem;
  border-radius: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  transition: box-shadow 0.3s, transform 0.3s;
}

.service-card:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  transform: scale(1.02);
}

.service-icon {
  width: 3rem;
  height: 3rem;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 0.5rem;
  margin-bottom: 1.5rem;
}

.service-card h3 {
  font-size: 1.25rem;
  font-weight: bold;
  color: white;
  margin-bottom: 1rem;
}

.service-card p {
  color: #d1d5db;
}

.bg-yellow {
  background-color: #fef9c3;
  color: #ca8a04;
}
.bg-pink {
  background-color: #fce7f3;
  color: #db2777;
}
.bg-red {
  background-color: #fee2e2;
  color: #dc2626;
}
.bg-indigo {
  background-color: #e0e7ff;
  color: #4f46e5;
}
.bg-cyan {
  background-color: #cffafe;
  color: #06b6d4;
}

/* CTA Section */
.cta-section {
  padding: 2.5rem 1rem;
  background: linear-gradient(to bottom right, #0f172a, #134e4a, #1e3a8a);
}

@media (min-width: 768px) {
  .cta-section {
    padding: 5rem 1rem;
  }
}

.cta-container {
  max-width: 1200px;
  margin: 0 auto;
}

.cta-box {
  position: relative;
  overflow: hidden;
  border-radius: 1rem;
  padding: 2rem;
  background: linear-gradient(
    to right,
    rgba(13, 148, 136, 0.1),
    rgba(59, 130, 246, 0.1)
  );
}

@media (min-width: 640px) {
  .cta-box {
    padding: 3rem;
  }
}

.cta-pulse-bg {
  position: absolute;
  inset: 0;
  background: radial-gradient(
    circle at center,
    rgba(0, 255, 255, 0.1) 0%,
    transparent 100%
  );
  animation: pulse 3s infinite;
  pointer-events: none;
}

@keyframes pulse {
  0%,
  100% {
    opacity: 0.5;
  }
  50% {
    opacity: 1;
  }
}

.cta-content {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 2rem;
  align-items: center;
  justify-content: space-between;
}

@media (min-width: 1024px) {
  .cta-content {
    flex-direction: row;
  }
}

.cta-text {
  width: 100%;
}

@media (min-width: 1024px) {
  .cta-text {
    width: 66.6667%;
  }
}

.cta-heading {
  font-size: 1.25rem;
  font-weight: bold;
  color: white;
  margin-bottom: 1rem;
}

@media (min-width: 768px) {
  .cta-heading {
    font-size: 2rem;
  }
}

@media (min-width: 1024px) {
  .cta-heading {
    font-size: 2.5rem;
  }
}

.cta-description {
  color: #d1d5db; /* Tailwind's gray-300 */
  margin-bottom: 0.5rem;
}

.cta-buttons {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
}

.cta-button {
  padding: 1rem 2rem;
  background: linear-gradient(
    to right,
    #14b8a6,
    #3b82f6
  ); /* from-teal-500 to-blue-500 */
  color: white;
  font-weight: 600;
  border: none;
  border-radius: 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.cta-button:hover {
  box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.2);
}

</style>
    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <!-- Background Elements -->
      <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-radial-bg"></div>
      </div>

      <!-- Content Container -->
      <div class="container hero-content">
        <div class="hero-wrapper">
          <!-- Text Content -->
          <div class="hero-text">
            <h1 class="hero-title">
              <span class="hero-title-gradient">
                Android App Development Services
              </span>
            </h1>

            <p class="hero-description">
              At Equitysoft Technologies, we specialize in delivering
              high-quality Android app development services tailored to meet
              your unique business goals. As a trusted Android app development
              company, we combine deep domain expertise with the latest
              technologies to build robust, user-focused apps that thrive in
              today's competitive mobile landscape.
            </p>
          </div>

          <!-- CTA Buttons & Social Proof -->
          <div class="hero-cta-section">
            <!-- Primary Button -->
            <button class="primary-btn">
              <div class="btn-overlay"></div>
              <span class="btn-content">
                CONSULT NOW
                <i class="fa-solid fa-arrow-right btn-arrow"></i>
              </span>
            </button>

            <!-- Social Proof -->
            <div class="social-proof">
              <div class="avatar-stack">
                <img
                  src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-1.jpg"
                  class="avatar"
                  alt="Client"
                />
                <img
                  src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-2.jpg"
                  class="avatar"
                  alt="Client"
                />
                <img
                  src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-3.jpg"
                  class="avatar"
                  alt="Client"
                />
              </div>
              <div class="rating-info">
                <div class="stars">
                  <i class="fa-solid fa-star star"></i>
                  <i class="fa-solid fa-star star"></i>
                  <i class="fa-solid fa-star star"></i>
                  <i class="fa-solid fa-star star"></i>
                  <i class="fa-solid fa-star star"></i>
                </div>
                <p class="rating-text">Trusted by 500+ Clients</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon stat-icon-teal">
            <i class="fa-solid fa-users stat-icon-text"></i>
          </div>
          <div class="stat-number">30+</div>
          <p class="stat-label">Android Developers</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon stat-icon-blue">
            <i class="fa-solid fa-star stat-icon-text"></i>
          </div>
          <div class="stat-number">6+</div>
          <p class="stat-label">Years of Avg. Developer Exp.</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon stat-icon-purple">
            <i class="fa-solid fa-heart stat-icon-text"></i>
          </div>
          <div class="stat-number">90%</div>
          <p class="stat-label">Talent Retention Rate</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon stat-icon-pink">
            <i class="fa-solid fa-circle-check stat-icon-text"></i>
          </div>
          <div class="stat-number">100%</div>
          <p class="stat-label">Refund Policy*</p>
        </div>
      </div>
    </section>

    <!-- Technologies We Use with Flutter Section -->
    <section class="flutter-technologies">
      <div class="background-overlay"></div>

      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Technologies We Use with Flutter</h2>
          <p class="section-description">
            Leveraging cutting-edge technologies and frameworks to build
            powerful, scalable Flutter applications that deliver exceptional
            user experiences.
          </p>
        </div>

        <div class="tech-grid">
          <!-- Dart -->
          <div class="tech-card dart-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-code"></i>
              </div>
              <h3 class="tech-title">Dart</h3>
              <p class="tech-description">
                Google's programming language optimized for UI development
              </p>
            </div>
          </div>

          <!-- Firebase -->
          <div class="tech-card firebase-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-fire"></i>
              </div>
              <h3 class="tech-title">Firebase</h3>
              <p class="tech-description">
                Backend services, authentication, and real-time database
              </p>
            </div>
          </div>

          <!-- Provider -->
          <div class="tech-card provider-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <h3 class="tech-title">Provider</h3>
              <p class="tech-description">
                State management solution for Flutter applications
              </p>
            </div>
          </div>

          <!-- REST APIs -->
          <div class="tech-card rest-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-plug"></i>
              </div>
              <h3 class="tech-title">REST APIs</h3>
              <p class="tech-description">
                Seamless integration with web services and databases
              </p>
            </div>
          </div>

          <!-- SQLite -->
          <div class="tech-card sqlite-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-database"></i>
              </div>
              <h3 class="tech-title">SQLite</h3>
              <p class="tech-description">
                Local database storage for offline functionality
              </p>
            </div>
          </div>

          <!-- Native Plugins -->
          <div class="tech-card native-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-puzzle-piece"></i>
              </div>
              <h3 class="tech-title">Native Plugins</h3>
              <p class="tech-description">
                Access to device features and native functionality
              </p>
            </div>
          </div>

          <!-- GraphQL -->
          <div class="tech-card graphql-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-share-nodes"></i>
              </div>
              <h3 class="tech-title">GraphQL</h3>
              <p class="tech-description">
                Efficient data fetching and API management
              </p>
            </div>
          </div>

          <!-- Material Design -->
          <div class="tech-card material-card">
            <div class="tech-card-overlay"></div>
            <div class="tech-card-content">
              <div class="tech-icon">
                <i class="fa-solid fa-palette"></i>
              </div>
              <h3 class="tech-title">Material Design</h3>
              <p class="tech-description">
                Beautiful, consistent UI components and animations
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Industries We Serve Section -->
    <section id="industries" class="section-industries">
      <div class="background-effect"></div>

      <div class="section-container">
        <div class="section-header">
          <h2 class="section-title">
            <span class="gradient-title">Industries We Serve</span>
          </h2>
          <p class="section-description">
            We deliver innovative Android solutions across diverse industries,
            helping businesses transform their operations and enhance customer
            experiences.
          </p>
        </div>

        <div class="industries-grid">
          <!-- Example Industry Card -->
          <div class="industry-card">
            <div class="hover-background"></div>
            <div class="card-content">
              <div class="card-icon">
                <i class="fa-solid fa-heart-pulse"></i>
              </div>
              <h3 class="card-title">Healthcare</h3>
            </div>
          </div>

          <!-- Repeat industry-card with relevant icons and titles -->
          <!-- ... (Repeat for each industry as before) ... -->
        </div>
      </div>
    </section>

    <section id="services-section">
      <div class="container">
        <div class="section-header">
          <h2><span>Our Android Development Services</span></h2>
          <p>
            We offer comprehensive Android app development solutions to help
            your business thrive in the mobile-first world.
          </p>
        </div>
        <div class="services-grid">
          <div class="service-card">
            <div class="service-icon bg-yellow">
              <i class="fa-solid fa-lightbulb"></i>
            </div>
            <h3>Android App Development Consultation</h3>
            <p>
              Get expert insights into your Android app idea. Our consultants
              evaluate your business needs, define a clear tech roadmap, and
              help you create a successful strategy from ideation to launch.
            </p>
          </div>

          <div class="service-card">
            <div class="service-icon bg-pink">
              <i class="fa-solid fa-pencil-ruler"></i>
            </div>
            <h3>Android UI/UX Design</h3>
            <p>
              We design sleek, intuitive interfaces following Google’s Material
              Design guidelines to craft seamless experiences that drive
              engagement.
            </p>
          </div>

          <div class="service-card">
            <div class="service-icon bg-red">
              <i class="fa-solid fa-code"></i>
            </div>
            <h3>Custom Android Application Development</h3>
            <p>
              From concept to deployment, we build secure, scalable Android apps
              aligned with your brand, whether B2C or enterprise-level.
            </p>
          </div>

          <div class="service-card">
            <div class="service-icon bg-indigo">
              <i class="fa-solid fa-bug"></i>
            </div>
            <h3>Android App Testing</h3>
            <p>
              Ensure flawless performance with our comprehensive testing
              services covering functionality, usability, and device
              compatibility.
            </p>
          </div>

          <div class="service-card">
            <div class="service-icon bg-cyan">
              <i class="fa-solid fa-tablet-screen-button"></i>
            </div>
            <h3>Multi-Device Deployment</h3>
            <p>
              Launch your app across smartphones, tablets, smart TVs, and
              wearables with consistent performance and UI across devices.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section id="cta" class="cta-section">
      <div class="cta-container">
        <div class="cta-box" role="region" aria-labelledby="cta-heading">
          <div class="cta-pulse-bg"></div>
          <div class="cta-content">
            <div class="cta-text">
              <h2 id="cta-heading" class="cta-heading">
                Ready to Turn Your App Idea into Reality?
              </h2>
              <p class="cta-description">
                Partner with our expert Android developers to build
                high-performance, scalable, and user-friendly apps that stand
                out on the Play Store.
              </p>
            </div>
            <div class="cta-buttons">
              <a
                href="https://equitysofttechnologies.com/contact-us/"
                aria-label="Contact us to build your Android app"
              >
                <button class="cta-button">
                  🚀 Build Your Android App Today!
                </button>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php
get_footer();
























