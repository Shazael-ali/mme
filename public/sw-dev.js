/**
 * Copyright 2018 Google Inc. All Rights Reserved.
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *     http://www.apache.org/licenses/LICENSE-2.0
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

// If the loader is already loaded, just stop.
if (!self.define) {
  let registry = {};

  // Used for `eval` and `importScripts` where we can't get script URL by other means.
  // In both cases, it's safe to use a global var because those functions are synchronous.
  let nextDefineUri;

  const singleRequire = (uri, parentUri) => {
    uri = new URL(uri + ".js", parentUri).href;
    return registry[uri] || (
      
        new Promise(resolve => {
          if ("document" in self) {
            const script = document.createElement("script");
            script.src = uri;
            script.onload = resolve;
            document.head.appendChild(script);
          } else {
            nextDefineUri = uri;
            importScripts(uri);
            resolve();
          }
        })
      
      .then(() => {
        let promise = registry[uri];
        if (!promise) {
          throw new Error(`Module ${uri} didn’t register its module`);
        }
        return promise;
      })
    );
  };

  self.define = (depsNames, factory) => {
    const uri = nextDefineUri || ("document" in self ? document.currentScript.src : "") || location.href;
    if (registry[uri]) {
      // Module is already loading or loaded.
      return;
    }
    let exports = {};
    const require = depUri => singleRequire(depUri, uri);
    const specialDeps = {
      module: { uri },
      exports,
      require
    };
    registry[uri] = Promise.all(depsNames.map(
      depName => specialDeps[depName] || require(depName)
    )).then(deps => {
      factory(...deps);
      return exports;
    });
  };
}
define(['./workbox-50944883'], (function (workbox) { 'use strict';

  self.addEventListener('message', event => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
      self.skipWaiting();
    }
  });

  /**
   * The precacheAndRoute() method efficiently caches and responds to
   * requests for URLs in the manifest.
   * See https://goo.gl/S9QRab
   */
  workbox.precacheAndRoute([{
    "url": "images/1.jpg",
    "revision": "da0f91657d0e3aa8752936b9bfc5e8c2"
  }, {
    "url": "images/2.jpg",
    "revision": "c36cb1263153640ccf89c6618ac7c947"
  }, {
    "url": "images/3.jpg",
    "revision": "23cae6b334b957666c6a61c68b717213"
  }, {
    "url": "images/about-home.jpg",
    "revision": "db8d5538747b35ee4537719fd5a8b2d6"
  }, {
    "url": "images/about-sec2-img1.png",
    "revision": "b82714252a804e0d41dcf369674b02e7"
  }, {
    "url": "images/about-sec2-img2.png",
    "revision": "076e61c46d4cf2700f204411ae814db1"
  }, {
    "url": "images/aboutbanner.png",
    "revision": "0f3131e7fc4f0f7bf602230117617cc4"
  }, {
    "url": "images/arrow-circle-right.svg",
    "revision": "524297a8758c70559f6cc8567c2742e9"
  }, {
    "url": "images/arrow-right.svg",
    "revision": "cb55caeae3dab0f32627283a8d801e35"
  }, {
    "url": "images/Banner.jpg",
    "revision": "930a4cfdbe55d3789f3c5a7d8072e19a"
  }, {
    "url": "images/email.svg",
    "revision": "c4309055706a78f42ed840d0888caa60"
  }, {
    "url": "images/Facebook.svg",
    "revision": "fa6b8fd422ec711a3c996c7e7386201c"
  }, {
    "url": "images/Frame.svg",
    "revision": "f2b8fba07876e896aeb64080574f1f0c"
  }, {
    "url": "images/history-specialline.png",
    "revision": "ff9605b5533be181e58c3fcd178ca352"
  }, {
    "url": "images/home-priv-1.jpg",
    "revision": "3415eb95c781eb3f78ea5a10a027f074"
  }, {
    "url": "images/home-priv-2.jpg",
    "revision": "aacfb328a367e747df18e1c935e619bd"
  }, {
    "url": "images/home-priv-3.jpg",
    "revision": "c7c254401be457385b43113b3f652362"
  }, {
    "url": "images/images.jpg",
    "revision": "05035cb60972256d3d9fb43d4b268ace"
  }, {
    "url": "images/Instagram.svg",
    "revision": "6aae702b76e74825b7d267720086664e"
  }, {
    "url": "images/location.svg",
    "revision": "c0d2d29eaab9380145d3bbc74c6ab1c4"
  }, {
    "url": "images/locationbanner.jpg",
    "revision": "1159521c04b32d0214e0d15d1e72eabd"
  }, {
    "url": "images/logo-h.svg",
    "revision": "966d9cc7b1bae6746af6c414ad0731f9"
  }, {
    "url": "images/logo.png",
    "revision": "b5c36c06932c6b9a8b41e8b97c0666e6"
  }, {
    "url": "images/logo.svg",
    "revision": "99ce866012792169de7317a2385e2c62"
  }, {
    "url": "images/map.png",
    "revision": "9b0f74387278858b9191d42235fbab3a"
  }, {
    "url": "images/map.svg",
    "revision": "91a2b296d654fe5e7acb076b2965add8"
  }, {
    "url": "images/map1.svg",
    "revision": "33ab36d9197bd5b3d47ad26babcbb470"
  }, {
    "url": "images/mobile.svg",
    "revision": "1b648315d3849635390ec183c4a89e7a"
  }, {
    "url": "images/phone.svg",
    "revision": "93b6c4adf74c64d9a886ff2267114453"
  }, {
    "url": "images/serv1.jpg",
    "revision": "c132baabf39f55b0864ee175a4d725e3"
  }, {
    "url": "images/sms.svg",
    "revision": "de14b001a2967fd45d4737980f99de81"
  }, {
    "url": "images/tiktok.svg",
    "revision": "3ffe41cda86ebad8c7a4c30466b505bd"
  }, {
    "url": "images/triangles.png",
    "revision": "60add081daf64f4b91a37fdee12838df"
  }, {
    "url": "images/white-pure.jpg",
    "revision": "d0a8f3d11ee23c76814bc2f7884be987"
  }, {
    "url": "images/white-shape.png",
    "revision": "ab94f1dbed4219db3ef71f8aac617862"
  }, {
    "url": "images/whiteshape.png",
    "revision": "1f3b256ea070eff7f098ef4d23714929"
  }, {
    "url": "images/why-1.svg",
    "revision": "059992f7be160aea85c5e316bf4afd50"
  }, {
    "url": "images/why-2.svg",
    "revision": "fdf207e3726b84f8bb29dc9ee1b15933"
  }, {
    "url": "images/why-3.svg",
    "revision": "f4e9c6b786fd92c0e9a9180ce2b6113a"
  }, {
    "url": "images/why-4.svg",
    "revision": "77109bd3c8e181bce1b3f36671a8cdeb"
  }, {
    "url": "images/yellow-line.png",
    "revision": "149b976e0b19352c4c3518bb18b77e70"
  }, {
    "url": "images/yellowframe.png",
    "revision": "9f7aa9fdbcf0193b8143a2c12636558c"
  }, {
    "url": "images/youtube.svg",
    "revision": "fd0ae283668e73f3867824ea0a599de5"
  }, {
    "url": "manifest.json",
    "revision": "9e00d3d643c8e73256f7fe3919d84c13"
  }], {});
  workbox.cleanupOutdatedCaches();

}));
//# sourceMappingURL=sw-dev.js.map
