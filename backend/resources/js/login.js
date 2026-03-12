import gsap from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
  const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

  tl.from('.login-card-animate', {
    opacity: 0,
    y: 30,
    duration: 0.8,
  })
    .from(
      '.login-title-animate',
      {
        opacity: 0,
        x: -20,
        duration: 0.5,
      },
      '-=0.5'
    )
    .from(
      '.login-subtitle-animate',
      {
        opacity: 0,
        x: -20,
        duration: 0.4,
      },
      '-=0.3'
    )
    .from(
      '.login-form label, .login-form input, .login-remember, .login-btn-animate',
      {
        opacity: 0,
        y: 12,
        duration: 0.4,
        stagger: 0.06,
      },
      '-=0.2'
    )
    .from(
      '.login-orb-animate',
      {
        scale: 0,
        opacity: 0,
        duration: 1,
        ease: 'back.out(1.2)',
      },
      '-=1'
    );

  gsap.to('.login-orb-animate', {
    y: 'random(-6, 6)',
    duration: 4,
    repeat: -1,
    yoyo: true,
    ease: 'sine.inOut',
  });
});
