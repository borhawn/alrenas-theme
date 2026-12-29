// Platform demo: the plate in the photo tilts for real. A small WebGL2 shader traces the
// plate, its side wall and the opening with the photo's own camera (fitted to the opening,
// the wood panel's edges and the plate, 2200 x 1238 px), so the wood covers whatever sinks
// below it. The plate carries the artwork printed on the real one. Where WebGL2 is missing
// the plain photo stays. World units: 1 = radius of the opening; z = 0 is the wood surface.
(() => {
  const demo = document.querySelector('[data-platform-demo]');
  if (!demo) return;

  const canvas = demo.querySelector('[data-demo-canvas]');
  const pad = demo.querySelector('[data-demo-pad]');
  const dot = demo.querySelector('[data-demo-dot]');
  const tilt = demo.querySelector('[data-demo-tilt]');
  const resist = demo.querySelector('[data-demo-resist]');
  const tiltOut = demo.querySelector('[data-demo-tilt-out]');
  const resistOut = demo.querySelector('[data-demo-resist-out]');
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const YAW = 0.5165; // the plate's 1-21 line, seen from the camera
  const weight = { x: 0, y: 0 }; // where the patient's weight is, -1..1 in plate directions
  const lean = { x: 0, y: 0, vx: 0, vy: 0 }; // plate tilt in degrees
  let touched = false;
  let visible = false;
  let running = false;
  let last = 0;
  let clock = 0;
  let render = () => {};

  const limit = () => Number(tilt.value) * (1 - 0.6 * Number(resist.value) / 50);

  const showDot = () => {
    dot.style.setProperty('--x', weight.x);
    dot.style.setProperty('--y', -weight.y);
  };

  const step = dt => {
    if (!touched && !still) {
      clock += dt;
      weight.x = 0.72 * Math.sin(clock * 0.9);
      weight.y = 0.6 * Math.sin(clock * 0.63 + 1.1);
      showDot();
    }
    const max = limit();
    const speed = 8 - 5 * Number(resist.value) / 50;
    if (still) {
      lean.x = weight.x * max;
      lean.y = weight.y * max;
      return;
    }
    ['x', 'y'].forEach(axis => {
      const v = 'v' + axis;
      lean[v] += (speed * speed * (weight[axis] * max - lean[axis]) - 1.5 * speed * lean[v]) * dt;
      lean[axis] += lean[v] * dt;
    });
    const size = Math.hypot(lean.x, lean.y);
    const stop = Number(tilt.value);
    if (size > stop) {
      lean.x *= stop / size;
      lean.y *= stop / size;
    }
  };

  const frame = now => {
    if (!visible || document.hidden) { running = false; return; }
    step(Math.min((now - last) / 1000, 0.04));
    last = now;
    render();
    requestAnimationFrame(frame);
  };
  const wake = () => {
    if (still) { step(0); render(); return; }
    if (running || !visible) return;
    running = true;
    last = performance.now();
    requestAnimationFrame(frame);
  };

  const update = () => {
    const text = Number(tilt.value) ? `${tilt.value}°` : tilt.dataset.locked;
    tiltOut.textContent = text;
    resistOut.textContent = `${resist.value} / 50`;
    tilt.setAttribute('aria-valuetext', text);
    demo.classList.toggle('is-locked', !Number(tilt.value));
    [tilt, resist].forEach(range => {
      range.parentElement.style.setProperty('--at', (range.value - range.min) / (range.max - range.min));
    });
    wake();
  };
  tilt.addEventListener('input', update);
  resist.addEventListener('input', update);

  const place = (x, y) => {
    const size = Math.max(1, Math.hypot(x, y));
    touched = true;
    weight.x = x / size;
    weight.y = y / size;
    showDot();
    wake();
  };
  const follow = event => {
    const box = pad.getBoundingClientRect();
    const reach = box.width * 0.4;
    place((event.clientX - box.left - box.width / 2) / reach, -(event.clientY - box.top - box.height / 2) / reach);
  };
  pad.addEventListener('pointerdown', event => {
    event.preventDefault();
    dot.focus({ preventScroll: true });
    pad.setPointerCapture(event.pointerId);
    follow(event);
  });
  pad.addEventListener('pointermove', event => {
    if (pad.hasPointerCapture(event.pointerId)) follow(event);
  });
  dot.addEventListener('keydown', event => {
    const move = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, 1], ArrowDown: [0, -1] }[event.key];
    if (!move) return;
    event.preventDefault();
    place(weight.x + move[0] * 0.15, weight.y + move[1] * 0.15);
  });

  const vertex = `#version 300 es
  in vec2 p; out vec2 q;
  void main(){ q = vec2(p.x * .5 + .5, .5 - p.y * .5) * vec2(2200., 1238.); gl_Position = vec4(p, 0., 1.); }`;

  const fragment = `#version 300 es
  precision highp float;
  in vec2 q; out vec4 color;
  uniform sampler2D art; uniform vec3 N, U, V;
  const vec3 CAM = vec3(.009635, -5.311318, 1.767274), RIGHT = vec3(.999999, .00036, .001355),
    UP = vec3(-.001402, .256867, .966446), AHEAD = vec3(0., .966447, -.256867);
  const vec3 MID = vec3(-.0087, -.0182, .036);
  const float F = 2954.5634, R = .951, DEEP = .3;

  // The opening isn't a perfect circle in the photo; this follows its measured outline.
  float rim(vec2 p){ float a = atan(p.y, p.x); return 1.0045 + .00529 * sin(a) - .00415 * cos(2. * a) - .00098 * sin(2. * a); }

  vec4 trace(vec2 at){
    if (at.x < 556. + (at.y - 640.) * .047) return vec4(0.); // the side bar stands in front
    vec3 d = normalize(AHEAD + RIGHT * (at.x - 1100.) / F - UP * (at.y - 619.) / F);
    vec3 hole = CAM - d * CAM.z / d.z;
    bool open = length(hole.xy) < rim(hole.xy);

    // Plate: top face, then side wall
    float best = 1e9; vec3 paint = vec3(0.);
    float facing = dot(d, N);
    if (facing < 0.) {
      float t = dot(MID - CAM, N) / facing;
      vec3 h = CAM + d * t - MID;
      vec2 s = vec2(dot(h, U), dot(h, V)) / R;
      float r = length(s);
      if (r < 1.) {
        best = t;
        float ink = texture(art, vec2(.5 + s.x * .492, .5 - s.y * .492)).r;
        vec3 face = mix(vec3(.915, .92, .935), vec3(.965, .965, .975), smoothstep(-.8, .8, s.x + s.y * .3));
        face *= 1. + .35 * dot(N.xy, vec2(.35, -.6));
        paint = mix(vec3(.17, .18, .2), min(face, vec3(.985)), ink);
        paint = mix(paint, vec3(.80, .79, .77), smoothstep(.985, .989, r));
        paint = mix(paint, vec3(.95, .93, .89), smoothstep(.990, .994, r));
      }
    }
    vec3 o = CAM - MID;
    vec3 oc = o - N * dot(o, N), dc = d - N * facing;
    float a = dot(dc, dc), b = dot(oc, dc), c = dot(oc, oc) - R * R, disc = b * b - a * c;
    if (disc > 0.) {
      float t = (-b - sqrt(disc)) / a;
      vec3 h = o + d * t;
      float down = -dot(h, N);
      if (down > 0. && down < DEEP && t < best) {
        best = t;
        vec3 side = normalize(h - N * dot(h, N));
        paint = mix(vec3(.725, .685, .645), vec3(.54, .535, .52), smoothstep(.01, .15, down));
        paint = mix(paint, vec3(.70, .70, .68), smoothstep(.45, .95, abs(side.x)));
        paint *= .97 + .05 * side.x;
        paint = mix(vec3(.94, .92, .875), paint, smoothstep(.008, .014, down));
        // it darkens as it goes down into the opening
        paint *= mix(.62, 1., smoothstep(-.16, .02, (CAM + d * t).z));
      }
    }
    bool hit = best < 1e8;
    float z = hit ? (CAM + d * best).z : -1.;
    if (hit && (z > 0. || open)) return vec4(paint, 1.);
    if (!open) return vec4(0.);

    // Inside of the opening: plywood edge, metal ring, dark below
    float ha = dot(d.xy, d.xy), hb = dot(CAM.xy, d.xy), hc = dot(CAM.xy, CAM.xy) - 1.01;
    float t = (-hb + sqrt(max(hb * hb - ha * hc, 0.))) / ha;
    float depth = -(CAM + d * t).z;
    vec3 inner = mix(vec3(.66, .66, .65), vec3(.11, .11, .115), smoothstep(.05, .24, depth));
    vec3 wood = mix(vec3(.60, .46, .35), vec3(.42, .31, .235), smoothstep(.0, .05, depth));
    inner = mix(wood, inner, smoothstep(.040, .046, depth));
    return vec4(inner, 1.);
  }
  void main(){
    vec2 x = dFdx(q) * .25, y = dFdy(q) * .25;
    vec4 sum = vec4(0.);
    for (int i = 0; i < 4; i++) {
      vec4 one = trace(q + (i % 2 == 0 ? -x : x) + (i < 2 ? -y : y));
      sum += vec4(one.rgb * one.a, one.a);
    }
    color = sum * .25;
  }`;

  const setUp = art => {
    const gl = canvas.getContext('webgl2', { alpha: true, premultipliedAlpha: true, antialias: false });
    if (!gl) return;
    const program = gl.createProgram();
    [[gl.VERTEX_SHADER, vertex], [gl.FRAGMENT_SHADER, fragment]].forEach(([type, source]) => {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      gl.attachShader(program, shader);
    });
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;
    gl.useProgram(program);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const p = gl.getAttribLocation(program, 'p');
    gl.enableVertexAttribArray(p);
    gl.vertexAttribPointer(p, 2, gl.FLOAT, false, 0, 0);
    gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, art);
    gl.generateMipmap(gl.TEXTURE_2D);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
    const sharp = gl.getExtension('EXT_texture_filter_anisotropic');
    if (sharp) gl.texParameterf(gl.TEXTURE_2D, sharp.TEXTURE_MAX_ANISOTROPY_EXT, Math.min(16, gl.getParameter(sharp.MAX_TEXTURE_MAX_ANISOTROPY_EXT)));
    const at = name => gl.getUniformLocation(program, name);
    const uniforms = [at('N'), at('U'), at('V')];

    render = () => {
      const ratio = Math.min(window.devicePixelRatio || 1, 2);
      const width = Math.round(canvas.clientWidth * ratio);
      const height = Math.round(canvas.clientHeight * ratio);
      if (!width || !height) return;
      if (canvas.width !== width || canvas.height !== height) {
        canvas.width = width;
        canvas.height = height;
        gl.viewport(0, 0, width, height);
      }
      const cos = Math.cos(YAW);
      const sin = Math.sin(YAW);
      const size = Math.hypot(lean.x, lean.y) * Math.PI / 180;
      const dx = size ? (lean.x * cos - lean.y * sin) * Math.PI / 180 / size : 0;
      const dy = size ? (lean.x * sin + lean.y * cos) * Math.PI / 180 / size : 0;
      const s = Math.sin(size);
      const c = Math.cos(size);
      // Tips the plate toward (dx, dy): that side goes down
      const turn = (x, y) => {
        const along = x * dx + y * dy;
        return [x + (c - 1) * along * dx, y + (c - 1) * along * dy, -s * along];
      };
      gl.uniform3f(uniforms[0], dx * s, dy * s, c);
      gl.uniform3f(uniforms[1], ...turn(cos, sin));
      gl.uniform3f(uniforms[2], ...turn(-sin, cos));
      gl.drawArrays(gl.TRIANGLES, 0, 3);
    };
    canvas.addEventListener('webglcontextlost', () => { canvas.hidden = true; });
    wake();
    render();
  };

  let loaded = false;
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible && !loaded) {
      loaded = true;
      const art = new Image();
      // The plate waits for the photo it sits in, or it would float on an empty frame.
      const photo = demo.querySelector('.platform-scene img');
      art.onload = () => {
        if (!photo || (photo.complete && photo.naturalWidth)) setUp(art);
        else photo.addEventListener('load', () => setUp(art), { once: true });
      };
      art.src = canvas.dataset.art;
    }
    wake();
  }, { rootMargin: '200px' }).observe(demo);
  document.addEventListener('visibilitychange', wake);
  window.addEventListener('resize', () => render());
  if (still) { weight.x = 0.5; weight.y = -0.5; }
  showDot();
  update();
})();
