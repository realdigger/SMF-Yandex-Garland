/* YandexGarland 1.3.4. See LICENSE for the upstream JavaScript license. */
(function () {
    'use strict';

    const garland = document.querySelector('.yandex-garland');
    if (!garland || garland.dataset.initialized) {
        return;
    }
    garland.dataset.initialized = '1';

    class GarlandNote {
        constructor(context, buffer) {
            this.context = context;
            this.buffer = buffer;
        }

        setup() {
            this.gainNode = this.context.createGain();
            this.source = this.context.createBufferSource();
            this.source.buffer = this.buffer;
            this.source.connect(this.gainNode);
            this.gainNode.connect(this.context.destination);
            this.gainNode.gain.setValueAtTime(1, this.context.currentTime);
        }

        play() {
            this.setup();
            this.source.start(this.context.currentTime);
        }

        stop() {
            var ct = this.context.currentTime + 1;
            this.gainNode.gain.exponentialRampToValueAtTime(.1, ct);
            this.source.stop(ct);
        }
    }

    const AudioContext = window.AudioContext || window.webkitAudioContext;
    let context;
    const sounds = [];

    if (garland.dataset.sound === '1' && AudioContext) {
        try {
            context = new AudioContext();
        } catch (error) {
            // The animation still works if audio is unavailable.
        }
    }

    if (context) {
        for (let index = 0; index < 36; index++) {
            const request = new XMLHttpRequest();
            request.open('GET', garland.dataset.audioUrl + 'sound' + (index + 1) + '.mp3');
            request.responseType = 'arraybuffer';
            request.onload = function () {
                if (request.status >= 200 && request.status < 300 && request.response) {
                    const decoding = context.decodeAudioData(request.response, buffer => { sounds[index] = buffer; }, () => {});
                    if (decoding) {
                        decoding.catch(() => {});
                    }
                }
            };
            request.send();
        }

        // Browsers require a user gesture before hover can play sound.
        document.addEventListener('click', function unlockAudio() {
            context.resume().then(() => document.removeEventListener('click', unlockAudio), () => {});
        });
    }

    function playNote(index) {
        if (!context || context.state !== 'running' || !sounds[index]) {
            return null;
        }
        const note = new GarlandNote(context, sounds[index]);
        note.play();
        return note;
    }

    garland.querySelectorAll('.b-ball_bounce').forEach(button => {
        let note;
        button.addEventListener('mouseenter', () => {
            ballBounce(button);
            note = playNote(Number(button.dataset.note));
        });
        button.addEventListener('mouseleave', () => {
            if (note) {
                note.stop();
                note = null;
            }
        });
        const right = button.querySelector('.b-ball__right');
        right.addEventListener('mouseenter', () => ballBounce(right));
    });

    function ballBounce(e) {
        if (['bounce', 'bounce1', 'bounce2', 'bounce3'].some(stage => e.classList.contains(stage))) {
            return;
        }
        toggleBounce(e);
    }

    function toggleBounce(i) {
        i.classList.add("bounce");

        function n() {
            i.classList.remove("bounce")
            i.classList.add("bounce1");

            function o() {
                i.classList.remove("bounce1")
                i.classList.add("bounce2");

                function p() {
                    i.classList.remove("bounce2")
                    i.classList.add("bounce3");

                    function q() {
                        i.classList.remove("bounce3");
                    }

                    setTimeout(q, 300)
                }

                setTimeout(p, 300)
            }

            setTimeout(o, 300)
        }

        setTimeout(n, 300)
    }

    const mainKeys = ["49", "50", "51", "52", "53", "54", "55", "56", "57", "48", "189", "187", "81", "87", "69", "82", "84", "89", "85", "73", "79", "80", "219", "221", "65", "83", "68", "70", "71", "72", "74", "75", "76", "186", "222", "220"];
    const extraKeys = ["90", "88", "67", "86", "66", "78", "77", "188", "190", "191"];
    const keyNotes = Object.create(null);
    mainKeys.forEach((key, index) => { keyNotes[key] = index; });
    extraKeys.forEach((key, index) => { keyNotes[key] = index; });

    if (garland.dataset.sound === '1' && garland.dataset.keyboard === '1') {
        document.addEventListener('keydown', event => {
            const index = keyNotes[event.which || event.keyCode];
            if (index === undefined) {
                return;
            }
            const ball = garland.querySelector('[data-note="' + index + '"]');
            if (ball) {
                ballBounce(ball);
            }
            if (context && context.state !== 'running') {
                context.resume().then(() => playNote(index), () => {});
            } else {
                playNote(index);
            }
        });
    }
})();
