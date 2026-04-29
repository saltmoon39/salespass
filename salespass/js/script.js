// =======オープニング========
window.addEventListener("load", () => {
  setTimeout(() => {
    document.getElementById("opening").classList.add("hide");
  }, 1500);
  setTimeout(() => {
    AOS.init();
    initSvgAnimation();
  }, 3000);
});
const policy = document.querySelector(".policy");
const leadership = document.querySelector(".leadership");
let policyAnimated = false;
let leadershipAnimated = false;
window.addEventListener("scroll", () => {
  // =======Policy背景色========
  const policyRect = policy.getBoundingClientRect();
  if (
    policyRect.top < window.innerHeight * 0.6 &&
    policyRect.bottom > window.innerHeight * 0.3
  ) {
    document.body.classList.add("active");
    if (!policyAnimated) {
      policyAnimated = true;
      const spans = document.querySelectorAll(".policy-text span");
      spans.forEach((span, i) => {
        setTimeout(() => {
          span.classList.add("show");
        }, i * 400);
      });
    }
  } else {
    document.body.classList.remove("active");
    policyAnimated = false;
  }

  // =======代表取締役名前遅れて表示========
  const leadershipRect = leadership.getBoundingClientRect();
  if (
    leadershipRect.top < window.innerHeight * 0.4 &&
    leadershipRect.bottom > window.innerHeight * 0.3
  ) {
    if (!leadershipAnimated) {
      leadershipAnimated = true;
      const titles = document.querySelectorAll(
        ".leadership-title, .leadername",
      );
      titles.forEach((el, i) => {
        setTimeout(() => {
          el.classList.add("show");
        }, i * 200);
      });
    }
  } else {
    leadershipAnimated = false;
  }
});
// ===== タイトル一文字ずつ表示 =====
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".anim-text").forEach((el) => {
    el.querySelectorAll("span").forEach((span, i) => {
      span.style.animationDelay = `${i * 0.1}s`;
    });
  });

  // ===== Policy１行ずつ表示 =====
  const animatePolicy = (el) => {
    const spans = el.querySelectorAll(".policy-text span");
    spans.forEach((span, i) => {
      setTimeout(() => {
        span.classList.add("show");
      }, i * 400);
    });
  };

  // ===== タイトルとServise画像 =====
  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        // 共通：active付与
        el.classList.add("active");
        // 1回だけ
        obs.unobserve(el);
      });
    },
    { threshold: 0.3 },
  );
  // ===== 監視対象 =====
  document
    .querySelectorAll(".anim-text, .anim-img-inner")
    .forEach((el) => observer.observe(el));
});
// ===== リボン =====
function initSvgAnimation() {
  const animateMask = (maskRect, svg) => {
    let start = null;
    const duration = 600;

    const svgWidth = svg.viewBox.baseVal.width;
    const isReverse = svg.classList.contains("reverse");

    const animate = (timestamp) => {
      if (!start) start = timestamp;

      const progress = timestamp - start;
      const width = Math.min((progress / duration) * svgWidth, svgWidth);

      if (isReverse) {
        // 👉 右から
        maskRect.setAttribute("width", width);
        maskRect.setAttribute("x", svgWidth - width);
      } else {
        // 👉 左から
        maskRect.setAttribute("width", width);
        maskRect.setAttribute("x", 0);
      }
      if (progress < duration) {
        requestAnimationFrame(animate);
      }
    };

    requestAnimationFrame(animate);
  };

  const observersecond = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const svg = entry.target;
        const maskRect = svg.querySelector(".maskRect");

        if (maskRect) {
          animateMask(maskRect, svg);
        }

        obs.unobserve(svg);
      });
    },
    { threshold: 0.3 },
  );

  document.querySelectorAll(".svg-animate").forEach((svg) => {
    observersecond.observe(svg);
  });
}
// ===== カーソル =====
const cursor = document.querySelector(".cursor");
const follower = document.querySelector(".cursor-follower");

let mouseX = 0;
let mouseY = 0;
let posX = 0;
let posY = 0;

document.addEventListener("mousemove", (e) => {
  mouseX = e.clientX;
  mouseY = e.clientY;

  cursor.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
});

// ぬるっと追従
function animate() {
  posX += (mouseX - posX) * 0.15;
  posY += (mouseY - posY) * 0.15;

  follower.style.transform = `translate(${posX}px, ${posY}px)`;

  requestAnimationFrame(animate);
}

animate();
// ===== ハンバーガー =====
const hamburger = document.getElementById("hamburger");
const spMenu = document.getElementById("spMenu");

hamburger.addEventListener("click", () => {
  hamburger.classList.toggle("active");
  spMenu.classList.toggle("active");
});
