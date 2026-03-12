import gsap from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
  const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

  tl.from('.welcome-hero', {
    opacity: 0,
    y: 40,
    duration: 1,
  })
    .from(
      '.welcome-title span',
      {
        opacity: 0,
        y: 60,
        duration: 0.8,
        stagger: 0.12,
      },
      '-=0.5'
    )
    .from(
      '.welcome-subtitle',
      {
        opacity: 0,
        y: 24,
        duration: 0.6,
      },
      '-=0.4'
    )
    .from(
      '.welcome-cta',
      {
        opacity: 0,
        y: 20,
        duration: 0.5,
        stagger: 0.1,
      },
      '-=0.3'
    )
    .from(
      '.welcome-orb',
      {
        scale: 0,
        opacity: 0,
        duration: 1.2,
        ease: 'back.out(1.4)',
      },
      '-=1.2'
    )
    .from(
      '.welcome-line',
      {
        scaleX: 0,
        transformOrigin: 'left',
        duration: 0.8,
      },
      '-=0.6'
    );

  gsap.to('.welcome-orb', {
    y: 'random(-8, 8)',
    duration: 3,
    repeat: -1,
    yoyo: true,
    ease: 'sine.inOut',
  });
});
