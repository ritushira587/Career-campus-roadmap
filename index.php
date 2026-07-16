<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerCampus | Level Up Your CS Career</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body>

    <nav style="background: rgba(255, 255, 255, 1); border-bottom: 1px solid rgba(0,0,0,0.06); padding: 0.75rem 4rem; position: sticky; top: 0; z-index: 1000; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div class="logo" style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="background: var(--primary); width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 16px var(--primary-glow);">
                <i data-lucide="terminal" style="color: #fff; width: 20px; height: 20px;"></i>
            </div>
            <a href="index.php" style="text-decoration: none; font-weight: 900; font-size: 1.4rem; color: var(--text-main); letter-spacing: -0.04em;">Career<span style="color: var(--primary);">Campus</span></a>
        </div>
        <div class="nav-links" style="display: flex; align-items: center; gap: 2.5rem;">
            <?php if(is_logged_in()): ?>
                <a href="dashboard/" class="neon-btn neon-btn-primary" style="padding: 0.7rem 2rem; border-radius: 50px; font-weight: 800;">Command Center</a>
            <?php else: ?>
                <a href="auth/login.php" style="color: var(--text-dim); text-decoration: none; font-weight: 800; font-size: 0.9rem; transition: 0.3s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-dim)'">Operator Login</a>
                <a href="auth/register.php" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2.25rem; border-radius: 50px; font-weight: 800; box-shadow: 0 10px 25px var(--primary-glow);">Join the Campaign</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container">
        <section class="hero" style="padding: 8rem 0; display: grid; grid-template-columns: 1.1fr 0.9fr; align-items: center; gap: 4rem;">
            <div class="hero-content">
                <div class="badge" style="background: #fff; color: var(--primary); border: 1.5px solid var(--primary-glow); font-weight: 900; padding: 0.6rem 1.25rem; border-radius: 50px; font-size: 0.7rem; box-shadow: 0 4px 12px var(--primary-glow); display: inline-flex; align-items: center; gap: 0.5rem;"><i data-lucide="shield-check" size="14"></i> ENTERPRISE CERTIFIED PROTOCOL</div>
                <h1 style="color: var(--text-main); font-weight: 900; letter-spacing: -0.05em; font-size: 5rem; line-height: 1.05; margin: 2.5rem 0;">Architect Your <br> <span style="color: #1a56db;">Ultimate Career.</span></h1>
                <p style="color: var(--text-dim); font-weight: 500; font-size: 1.35rem; max-width: 600px; margin-bottom: 3rem; line-height: 1.7;">The premium gamified environment designed to transform ambitious students into world-class technology leaders through specialized skill roadmaps.</p>
                
                <div class="hero-actions" style="display: flex; align-items: center; gap: 1.5rem;">
                    <a href="auth/register.php" class="neon-btn neon-btn-primary" style="padding: 1.3rem 3.5rem; border-radius: 50px; font-weight: 900; font-size: 1.15rem; box-shadow: 0 20px 40px var(--primary-glow);"><i data-lucide="zap"></i> Initialize Journey</a>
                    <a href="#skill-trees" class="neon-btn neon-btn-outline" style="padding: 1.3rem 3rem; border-radius: 50px; font-weight: 900; font-size: 1.15rem; background: #fff; border: 2px solid rgba(0,0,0,0.05); color: var(--text-dim); box-shadow: 0 10px 20px rgba(0,0,0,0.02);">Explore Specializations</a>
                </div>
            </div>
            
            <div class="hero-illustration" style="position: relative;">
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 140%; height: 140%; background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%); z-index: -1;"></div>
                <img src="assets/images/hero-visual.png" alt="Hero Illustration" class="animate-float" style="width: 100%; height: auto; border-radius: 2rem; filter: drop-shadow(0 30px 60px rgba(0,0,0,0.08));">
            </div>
        </section>


        <section id="skill-trees" style="padding: 8rem 0;">
            <div style="text-align: center; margin-bottom: 5rem;">
                <div class="badge" style="background: #f1f5f9; color: var(--text-dim); border-color: rgba(0,0,0,0.1); font-weight: 800;">Pathway Selection</div>
                <h2 style="font-size: 3.5rem; margin-top: 1.5rem; color: var(--text-main); font-weight: 900; letter-spacing: -0.03em;">Modern <span style="color: var(--primary);">Specializations</span></h2>
                <p style="color: var(--text-dim); margin-top: 1rem; font-size: 1.1rem; font-weight: 500;">Select a trajectory that aligns with your professional vision.</p>
            </div>
            
            <div class="grid-3">
                <div class="glass-card" style="border-top: 6px solid var(--primary); background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: var(--primary-glow); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 16px; margin-bottom: 2rem;">
                        <i data-lucide="database" style="color: var(--primary);" size="28"></i>
                    </div>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1.25rem; font-weight: 800; color: var(--text-main);">Systems Architect</h3>
                    <p style="color: var(--text-dim); margin-bottom: 2.5rem; line-height: 1.7; font-weight: 500;">Master hardware abstraction, distributed systems, and low-level optimization protocols.</p>
                    <a href="auth/register.php" style="color: var(--primary); text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 0.5rem; font-size: 1rem;">Initialize Roadmap <i data-lucide="arrow-right" size="18"></i></a>
                </div>
                
                <div class="glass-card" style="border-top: 6px solid var(--secondary); background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: var(--secondary-glow); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 16px; margin-bottom: 2rem;">
                        <i data-lucide="layout" style="color: var(--secondary);" size="28"></i>
                    </div>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1.25rem; font-weight: 800; color: var(--text-main);">Frontend Visionary</h3>
                    <p style="color: var(--text-dim); margin-bottom: 2.5rem; line-height: 1.7; font-weight: 500;">Craft next-generation interfaces with advanced interaction physics and reactive patterns.</p>
                    <a href="auth/register.php" style="color: var(--secondary); text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 0.5rem; font-size: 1rem;">Initialize Roadmap <i data-lucide="arrow-right" size="18"></i></a>
                </div>
                
                <div class="glass-card" style="border-top: 6px solid var(--accent); background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: var(--accent-glow); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 16px; margin-bottom: 2rem;">
                        <i data-lucide="shield" style="color: var(--accent);" size="28"></i>
                    </div>
                    <h3 style="font-size: 1.75rem; margin-bottom: 1.25rem; font-weight: 800; color: var(--text-main);">Security Sentinel</h3>
                    <p style="color: var(--text-dim); margin-bottom: 2.5rem; line-height: 1.7; font-weight: 500;">Engage in offensive and defensive cybersecurity strategies to protect digital infrastructure.</p>
                    <a href="auth/register.php" style="color: var(--accent); text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 0.5rem; font-size: 1rem;">Initialize Roadmap <i data-lucide="arrow-right" size="18"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer style="text-align: center; padding: 6rem 0; border-top: 1px solid var(--glass-border); background: #fff;">
        <p style="color: var(--text-dim); font-weight: 600;">&copy; 2024 CareerCampus. All systems operational. <span class="animate-pulse" style="color: var(--success);">●</span></p>
    </footer>

    <script>
        lucide.createIcons();
        
        gsap.from(".hero h1", { duration: 1, y: 30, opacity: 0, ease: "power4.out" });
        gsap.from(".hero p", { duration: 1, y: 20, opacity: 0, delay: 0.2, ease: "power4.out" });
        gsap.from(".hero-actions", { duration: 1, y: 20, opacity: 0, delay: 0.4, ease: "power4.out" });
        gsap.from(".hero-visual", { duration: 1.5, scale: 0.9, opacity: 0, delay: 0.6, ease: "expo.out" });
    </script>
</body>
</html>
