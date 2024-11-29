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
define(['./workbox-fe216d21'], (function (workbox) { 'use strict';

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
    "url": "images/arrow-left.svg",
    "revision": "632a421d389c6653bc0db7da7739f0d9"
  }, {
    "url": "images/arrow.svg",
    "revision": "186542be87891589144ebfc27f166f46"
  }, {
    "url": "images/footer-background.png",
    "revision": "a21537a957ac5f1a3b374231988678c4"
  }, {
    "url": "images/herbs.png",
    "revision": "a2b64745400ed0e3f556119965cf72e4"
  }, {
    "url": "images/home-banner.jpg",
    "revision": "61dec95ba6c331a234c388de9398fc54"
  }, {
    "url": "images/logo-aalico.png",
    "revision": "887167d0ab49570fc94fe717feaa0ddd"
  }, {
    "url": "images/logo-nav.svg",
    "revision": "ff5b98080183cd11e42f2b8ad41fa484"
  }, {
    "url": "images/logo.png",
    "revision": "887167d0ab49570fc94fe717feaa0ddd"
  }, {
    "url": "images/phone-svg.svg",
    "revision": "3c35d6996719afa216cf8667e6db59b7"
  }, {
    "url": "images/sec1.svg",
    "revision": "ecf5209046ecaca5a58db3b6d152f5aa"
  }, {
    "url": "images/sec2.svg",
    "revision": "c4c10466f5be62750c9067a1a66c34c7"
  }, {
    "url": "images/sec3.svg",
    "revision": "78dc414a64c6055b0c0773067d8a1dc3"
  }, {
    "url": "images/sec4.svg",
    "revision": "8943a502fd7114f78f65f1b02e901a81"
  }, {
    "url": "images/sec5.svg",
    "revision": "15bd341290d901492e3396860f98212b"
  }, {
    "url": "images/sec6.svg",
    "revision": "488c7b31e1f1b0b8d524b159f2e85952"
  }, {
    "url": "images/sec7.png",
    "revision": "92d4318f0a146d7892a6e07c681766c5"
  }, {
    "url": "images/sec8.svg",
    "revision": "8c3f3dc7b812066c70e9c3d632690739"
  }, {
    "url": "images/sector-banner.jpg",
    "revision": "aac613d4372bcd3c6f0494e9fbd31fc0"
  }, {
    "url": "images/sector-icon.png",
    "revision": "36ce6d10a23129fd1af524e07fbf4475"
  }, {
    "url": "images/swiper-one.png",
    "revision": "821698e8e25a35bc6eb91bcbc2a2dbf3"
  }, {
    "url": "images/swiper-two.png",
    "revision": "4ef2ae8ca4c854c5b7062555d2e06f72"
  }, {
    "url": "images/vision-icon-2030.png",
    "revision": "700f9f955b0573d94a06b5d3e0ce9d5a"
  }, {
    "url": "images/vision-icon.png",
    "revision": "bcfd213e72d8390671381a2cd3dd6c07"
  }, {
    "url": "manifest.json",
    "revision": "9e00d3d643c8e73256f7fe3919d84c13"
  }], {});
  workbox.cleanupOutdatedCaches();

}));
//# sourceMappingURL=sw-dev.js.map
