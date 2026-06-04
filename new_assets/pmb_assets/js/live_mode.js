(function () {
        var cfg = window.liveModeConfig || {};
        var dataUrl = cfg.dataUrl || "";
        var rotateMs = Number(cfg.rotateMs || 25000);
        var pollingMs = Number(cfg.pollingMs || 15000);

        var payload = cfg.initialPayload || {};
        var previousPayload = null;
        var currentTab = "daftar-ulang";
        var tabOrder = ["daftar-ulang", "daftar-awal", "perubahan"];
        var autoTimer = null;
        var progTimer = null;
        var sideSnapshot = null;
        var testAnimEnabled = !!cfg.testAnimation;
        var testAnimTimer = null;
        var testAnimInterval = 8000;
        var tickerTestEnabled = false;
        var tickerTestTimer = null;
        var tickerTestInterval = 8000;

        // DOM references
        var thead = document.getElementById("table-thead");
        var tbody = document.getElementById("table-tbody");
        var scrollWrap = document.getElementById("table-scroll-wrap");
        var tickerEl = document.getElementById("ticker-content");
        var tickerBar = document.querySelector(".ticker-bar");
        var periodText = document.getElementById("period-text");
        var updatedText = document.getElementById("updated-at");
        var clockText = document.getElementById("clock-now");
        var thPrevYear = document.getElementById("th-prev-year");
        var thCurrYear = document.getElementById("th-curr-year");
        var tabIndicator = document.getElementById("tab-indicator");
        var tabProgress = document.getElementById("tab-progress");
        var liveShell = document.querySelector(".live-shell");
        var animTestToggle = document.getElementById("anim-test-toggle");
        var animTestFire = document.getElementById("anim-test-fire");
        var tickerTestToggle = document.getElementById("ticker-test-toggle");
        var tickerTestFire = document.getElementById("ticker-test-fire");
        var daConfirmedEl = document.getElementById("da-confirmed");
        var daPendingEl = document.getElementById("da-pending");
        var duConfirmedEl = document.getElementById("du-confirmed");
        var duPendingEl = document.getElementById("du-pending");

        // ── Helpers ──
        function fmt(n) { return new Intl.NumberFormat("id-ID").format(Number(n || 0)); }
        function fmtPct(n) { var v = Number(n || 0); return (v > 0 ? "+" : "") + v.toFixed(1) + "%"; }
        function getLevel(name) { return /magister/i.test(name || "") ? "S2" : "S1"; }
        function getInitials(name) {
            if (!name || name === "-") return "-";
            var skip = { dan: 1, of: 1, in: 1 };
            var words = name.trim().replace(/\s+/g, " ").split(" ").filter(function (w) { return w && !skip[w.toLowerCase()]; });
            return words.map(function (w) { return w.charAt(0).toUpperCase(); }).join("").slice(0, 3) || name.charAt(0).toUpperCase();
        }
        function yoyCls(v) { var n = Number(v || 0); return n > 0 ? "yoy-up" : n < 0 ? "yoy-down" : "yoy-flat"; }

        function getStorageFlag(key) {
            try {
                return window.localStorage ? localStorage.getItem(key) : null;
            } catch (err) {
                return null;
            }
        }

        function setStorageFlag(key, value) {
            try {
                if (window.localStorage) localStorage.setItem(key, value);
            } catch (err) {
                // ignore storage issues
            }
        }

        function pulseElement(el, cls, timeoutMs) {
            if (!el) return;
            timeoutMs = timeoutMs || 900;
            el.classList.remove(cls);
            void el.offsetWidth;
            el.classList.add(cls);
            clearTimeout(el.__pulseTimer);
            el.__pulseTimer = setTimeout(function () {
                el.classList.remove(cls);
            }, timeoutMs);
        }

        function pulseSideCard(cardEl, valueEls) {
            pulseElement(cardEl, "side-card-anim-hit", 1100);
            (valueEls || []).forEach(function (el) {
                pulseElement(el, "side-value-anim-hit", 1100);
            });
        }

        function showDeltaBadge(anchorEl, delta, isDemo) {
            if (!anchorEl) return;

            if (anchorEl.__deltaBadgeTimer) {
                clearTimeout(anchorEl.__deltaBadgeTimer);
                anchorEl.__deltaBadgeTimer = null;
            }

            anchorEl.querySelectorAll(".side-delta-badge, .side-delta-sweep, .side-delta-trail").forEach(function (node) {
                if (node && node.parentNode) node.parentNode.removeChild(node);
            });

            var badge = document.createElement("span");
            var sweep = document.createElement("span");
            var trail = document.createElement("span");
            var safeDelta = Number(delta || 0);
            var positive = safeDelta >= 0;
            var displayDelta = Math.abs(safeDelta) || 1;

            badge.className = "side-delta-badge " + (positive ? "up" : "down");
            badge.textContent = displayDelta;
            badge.setAttribute("aria-hidden", "true");

            sweep.className = "side-delta-sweep " + (positive ? "up" : "down");
            sweep.setAttribute("aria-hidden", "true");

            trail.className = "side-delta-trail " + (positive ? "up" : "down");
            trail.setAttribute("aria-hidden", "true");

            if (isDemo) {
                badge.classList.add("demo");
                sweep.classList.add("demo");
                trail.classList.add("demo");
            }

            if (positive) {
                badge.dataset.symbol = "+";
            } else {
                badge.dataset.symbol = "-";
            }

            anchorEl.appendChild(trail);
            anchorEl.appendChild(sweep);
            anchorEl.appendChild(badge);
            requestAnimationFrame(function () {
                trail.classList.add("show");
                sweep.classList.add("show");
                badge.classList.add("show");
            });

            anchorEl.__deltaBadgeTimer = setTimeout(function () {
                if (trail.parentNode) trail.parentNode.removeChild(trail);
                if (sweep.parentNode) sweep.parentNode.removeChild(sweep);
                if (badge.parentNode) badge.parentNode.removeChild(badge);
                if (anchorEl.__deltaBadgeTimer) {
                    clearTimeout(anchorEl.__deltaBadgeTimer);
                    anchorEl.__deltaBadgeTimer = null;
                }
            }, 1400);
        }

        function runSideDemoAnimation() {
            renderSide(true);
        }

        function stopTestAnimationTimer() {
            if (testAnimTimer) {
                clearInterval(testAnimTimer);
                testAnimTimer = null;
            }
        }

        function setTestAnimationMode(enabled) {
            testAnimEnabled = !!enabled;
            if (animTestToggle) animTestToggle.checked = testAnimEnabled;
            if (liveShell) liveShell.classList.toggle("anim-test-on", testAnimEnabled);
            setStorageFlag("pmbLiveAnimTest", testAnimEnabled ? "1" : "0");
            stopTestAnimationTimer();
            if (testAnimEnabled) {
                runSideDemoAnimation();
                testAnimTimer = setInterval(runSideDemoAnimation, testAnimInterval);
            }
        }

        function runTickerDemoAnimation() {
            if (!payload.confirmed_du_recent) {
                payload.confirmed_du_recent = [];
            }
            var names = ["Andi Wijaya", "Siti Aminah", "Rian Hidayat", "Dewi Lestari", "Eko Prasetyo", "Budi Santoso"];
            var prodis = ["S1 Teknik Informatika", "S1 Sistem Informasi", "S1 Teknik Industri", "S1 Teknik Sipil", "S1 Arsitektur"];
            var randomName = names[Math.floor(Math.random() * names.length)];
            var randomProdi = prodis[Math.floor(Math.random() * prodis.length)];
            var randomNpm = "06.2026.1." + Math.floor(10000 + Math.random() * 90000);
            
            var dummyItem = {
                name: randomName,
                prodi: randomProdi,
                npm: randomNpm,
                is_demo: true
            };
            
            payload.confirmed_du_recent = [dummyItem].concat(payload.confirmed_du_recent).slice(0, 10);
            renderTicker(randomNpm);
        }

        function stopTickerTestTimer() {
            if (tickerTestTimer) {
                clearInterval(tickerTestTimer);
                tickerTestTimer = null;
            }
        }

        function setTickerTestMode(enabled) {
            tickerTestEnabled = !!enabled;
            if (tickerTestToggle) tickerTestToggle.checked = tickerTestEnabled;
            setStorageFlag("pmbLiveTickerTest", tickerTestEnabled ? "1" : "0");
            stopTickerTestTimer();
            if (tickerTestEnabled) {
                runTickerDemoAnimation();
                tickerTestTimer = setInterval(runTickerDemoAnimation, tickerTestInterval);
            }
        }

        // ── Animate number ──
        function animNum(el, start, target, dur) {
            if (arguments.length === 2) {
                target = start;
                start = 0;
                dur = 800;
            } else if (arguments.length === 3) {
                dur = target;
                target = start;
                start = 0;
            }
            dur = dur || 800;
            start = Number(start || 0);
            target = Number(target || 0);
            var diff = target - start;
            var t0 = performance.now();
            (function tick(now) {
                var p = Math.min((now - t0) / dur, 1);
                var currentVal = start + diff * (1 - Math.pow(1 - p, 3));
                el.textContent = fmt(Math.round(currentVal));
                if (p < 1) requestAnimationFrame(tick);
            })(t0);
        }

        // ── Side panel ──
        function getSideData() {
            var sd = cfg.sideData || {};
            // Fallback: sum from table data if not explicitly provided
            if (!sd.da_confirmed && payload.top_da) {
                sd.da_confirmed = payload.top_da.reduce(function (s, r) { return s + Number(r.current_da || 0); }, 0);
            }
            if (!sd.du_confirmed && payload.top_du) {
                sd.du_confirmed = payload.top_du.reduce(function (s, r) { return s + Number(r.current_du || 0); }, 0);
            }
            return {
                daC: sd.da_confirmed || 0,
                daP: sd.da_pending || 0,
                duC: sd.du_confirmed || 0,
                duP: sd.du_pending || 0
            };
        }

        function renderSide(forcePulse) {
            var sd = getSideData();
            var prev = sideSnapshot;
            var firstRender = !prev;
            var daConfirmedChanged = forcePulse || firstRender || Number(prev.daC) !== Number(sd.daC);
            var daPendingChanged = forcePulse || firstRender || Number(prev.daP) !== Number(sd.daP);
            var duConfirmedChanged = forcePulse || firstRender || Number(prev.duC) !== Number(sd.duC);
            var duPendingChanged = forcePulse || firstRender || Number(prev.duP) !== Number(sd.duP);
            var daConfirmedDelta = forcePulse ? 1 : (prev ? Number(sd.daC) - Number(prev.daC) : sd.daC);
            var daPendingDelta = forcePulse ? 1 : (prev ? Number(sd.daP) - Number(prev.daP) : sd.daP);
            var duConfirmedDelta = forcePulse ? 1 : (prev ? Number(sd.duC) - Number(prev.duC) : sd.duC);
            var duPendingDelta = forcePulse ? 1 : (prev ? Number(sd.duP) - Number(prev.duP) : sd.duP);

            var daCard = document.querySelector(".card-da");
            var duCard = document.querySelector(".card-du");

            if (daConfirmedChanged) {
                var startVal = firstRender ? 0 : (forcePulse ? Math.max(0, sd.daC - 1) : Number(prev.daC));
                animNum(daConfirmedEl, startVal, sd.daC, 1650);
                pulseElement(daConfirmedEl, "side-value-anim-hit", 1700);
                if (!firstRender || forcePulse) showDeltaBadge(daConfirmedEl.parentNode, daConfirmedDelta, forcePulse);
            } else {
                daConfirmedEl.textContent = fmt(sd.daC);
            }

            if (daPendingChanged) {
                var startVal = firstRender ? 0 : (forcePulse ? Math.max(0, sd.daP - 1) : Number(prev.daP));
                animNum(daPendingEl, startVal, sd.daP, 1450);
                pulseElement(daPendingEl, "side-value-anim-hit", 1700);
                if (!firstRender || forcePulse) showDeltaBadge(daPendingEl.parentNode, daPendingDelta, forcePulse);
            } else {
                daPendingEl.textContent = fmt(sd.daP);
            }

            if (duConfirmedChanged) {
                var startVal = firstRender ? 0 : (forcePulse ? Math.max(0, sd.duC - 1) : Number(prev.duC));
                animNum(duConfirmedEl, startVal, sd.duC, 1650);
                pulseElement(duConfirmedEl, "side-value-anim-hit", 1700);
                if (!firstRender || forcePulse) showDeltaBadge(duConfirmedEl.parentNode, duConfirmedDelta, forcePulse);
            } else {
                duConfirmedEl.textContent = fmt(sd.duC);
            }

            if (duPendingChanged) {
                var startVal = firstRender ? 0 : (forcePulse ? Math.max(0, sd.duP - 1) : Number(prev.duP));
                animNum(duPendingEl, startVal, sd.duP, 1450);
                pulseElement(duPendingEl, "side-value-anim-hit", 1700);
                if (!firstRender || forcePulse) showDeltaBadge(duPendingEl.parentNode, duPendingDelta, forcePulse);
            } else {
                duPendingEl.textContent = fmt(sd.duP);
            }

            // Pulse the cards to draw attention
            if (!firstRender || forcePulse) {
                if (daConfirmedChanged || daPendingChanged) {
                    pulseElement(daCard, "side-card-anim-hit", 1600);
                }
                if (duConfirmedChanged || duPendingChanged) {
                    pulseElement(duCard, "side-card-anim-hit", 1600);
                }
            }

            sideSnapshot = sd;
        }

        // ── Tab indicator ──
        function updateTabInd() {
            var btn = document.querySelector(".tab-btn.active");
            if (btn && tabIndicator) {
                tabIndicator.style.left = btn.offsetLeft + "px";
                tabIndicator.style.width = btn.offsetWidth + "px";
            }
        }

        function switchTab(key) {
            if (key === currentTab) return;
            document.querySelectorAll(".tab-btn").forEach(function (b) {
                b.classList.remove("active");
                b.setAttribute("aria-selected", "false");
            });
            var t = document.querySelector('[data-tab="' + key + '"]');
            if (t) { t.classList.add("active"); t.setAttribute("aria-selected", "true"); }
            currentTab = key;
            updateTabInd();
            renderTable();
            resetAuto();
        }

        // ── Auto-switch tabs ──
        function resetAuto() {
            clearTimeout(autoTimer);
            clearInterval(progTimer);
            var bar = tabProgress;
            bar.classList.add("reset");
            bar.offsetHeight;
            bar.classList.remove("reset");
            bar.style.width = "0%";
            var elapsed = 0;
            progTimer = setInterval(function () {
                elapsed += 100;
                bar.style.width = ((elapsed / rotateMs) * 100) + "%";
            }, 100);
            autoTimer = setTimeout(function () {
                switchTab(tabOrder[(tabOrder.indexOf(currentTab) + 1) % tabOrder.length]);
            }, rotateMs);
        }

        // Tab click
        document.querySelectorAll(".tab-btn").forEach(function (btn) {
            btn.addEventListener("click", function () { switchTab(btn.dataset.tab); });
        });

        // ── Year headers ──
        function updateYearHeaders(type) {
            if (!payload || !payload.period) return;
            var cy = new Date(payload.period.end).getFullYear();
            var py = new Date(payload.period.prev_end).getFullYear();
            var labelPrev = type === "da" ? "Daftar Awal " + py : "Daftar Ulang " + py;
            var labelCurr = type === "da" ? "Daftar Awal " + cy : "Daftar Ulang " + cy;
            if (thPrevYear) thPrevYear.textContent = labelPrev;
            if (thCurrYear) thCurrYear.textContent = labelCurr;
        }

        // ── Get active data ──
        function getActiveData() {
            if (currentTab === "daftar-awal") return { rows: payload.top_da || [], prevKey: "previous_da", currKey: "current_da", yoyKey: "yoy_da", type: "da" };
            if (currentTab === "perubahan") return null; // handled separately
            return { rows: payload.top_du || [], prevKey: "previous_du", currKey: "current_du", yoyKey: "yoy_du", type: "du" };
        }

        function getSignifikanData() {
            var movers = payload.significant_movers || [];
            return movers.map(function (r, i) {
                return {
                    sigRank: i + 1,
                    name: r.name,
                    yoy_da: r.yoy_da,
                    yoy_du: r.yoy_du,
                    delta_da: r.delta_da,
                    delta_du: r.delta_du
                };
            });
        }

    // ── Pad rows ──
    function padRows(rows, target) {
    var result = (rows || []).slice(0, target);
    while (result.length < target) {
        result.push({ name: "-", rank: result.length + 1, current_da: 0, previous_da: 0, current_du: 0, previous_du: 0, yoy_da: 0, yoy_du: 0, rank_change: 0, is_placeholder: true });
    }
    return result;
}

// ── Row map for change detection ──
function getRowMap(rows) {
    var m = {};
    (rows || []).forEach(function (r) { m[r.name] = r; });
    return m;
}

// ── Render default table (DA/DU) ──
function renderDefaultTable() {
    var d = getActiveData();
    if (!d) return;
    thead.className = "table-thead layout-default";
    thead.innerHTML = '<div class="th">#</div><div class="th">Program Studi</div><div class="th th-center" id="th-prev-year">Tahun Lalu</div><div class="th th-center" id="th-curr-year">Tahun Ini</div><div class="th th-center">Perubahan</div>';
    updateYearHeaders(d.type);

    var rows = padRows(d.rows, 13);
    var prevMap = previousPayload ? getRowMap(previousPayload[d.type === "da" ? "top_da" : "top_du"]) : {};
    var totalPrev = 0, totalCurr = 0;
    var upC = 0, downC = 0;
    var maxVal = 1;
    rows.forEach(function (r) { totalPrev += Number(r[d.prevKey]); totalCurr += Number(r[d.currKey]); if (Number(r.rank_change) > 0) upC++; if (Number(r.rank_change) < 0) downC++; });
    rows.forEach(function (r) { maxVal = Math.max(maxVal, Number(r[d.prevKey]), Number(r[d.currKey])); });

    // Stats
    document.getElementById("s-label-1").textContent = "Total";
    document.getElementById("s-label-2").textContent = "Naik";
    document.getElementById("s-label-3").textContent = "Turun";
    document.getElementById("s-label-4").textContent = "Prodi";
    animNum(document.getElementById("s-val-1"), totalCurr, 1100);
    animNum(document.getElementById("s-val-2"), upC, 700);
    animNum(document.getElementById("s-val-3"), downC, 700);
    animNum(document.getElementById("s-val-4"), d.rows.length, 650);

    // Tab counts
    document.getElementById("count-du").textContent = (payload.top_du || []).length;
    document.getElementById("count-da").textContent = (payload.top_da || []).length;
    document.getElementById("count-sig").textContent = (payload.significant_movers || []).length;

    // Footer
    document.getElementById("footer-note").textContent = "Persentase dari total seluruh program studi";

    // Rows
    tbody.innerHTML = "";
    rows.forEach(function (row, idx) {
        var prev = prevMap[row.name];
        var changed = !!prev && (Number(prev[d.currKey]) !== Number(row[d.currKey]) || Number(prev.rank_change) !== Number(row.rank_change));
        var prevVal = Number(row[d.prevKey]);
        var currVal = Number(row[d.currKey]);
        var pct = totalCurr > 0 ? ((currVal / totalCurr) * 100).toFixed(1) : "0.0";
        var bwPrev = (prevVal / maxVal) * 100;
        var bwCurr = (currVal / maxVal) * 100;
        var rc = row.rank <= 3 ? "r" + row.rank : "";
        var hue = (idx * 31) % 360;
        var level = getLevel(row.name);
        var initials = row.is_placeholder ? "-" : getInitials(row.name);

        var chHtml;
        if (row.rank_change > 0) chHtml = '<span class="ch-badge up"><i class="fa-solid fa-caret-up" aria-hidden="true"></i>+' + row.rank_change + '</span>';
        else if (row.rank_change < 0) chHtml = '<span class="ch-badge down"><i class="fa-solid fa-caret-down" aria-hidden="true"></i>' + row.rank_change + '</span>';
        else chHtml = '<span class="ch-badge same">&mdash;</span>';

        var div = document.createElement("div");
        div.className = "t-row layout-default" + (changed ? " row-flip-in" : "") + (row.is_placeholder ? " placeholder-row" : "");
        if (changed) div.style.setProperty("--row-delay", (idx * 55) + "ms");

        div.innerHTML =
            '<div><div class="rank-num ' + rc + '">' + row.rank + '</div></div>' +
            '<div class="prodi-cell">' +
            (row.is_placeholder ? '' : '<span class="prodi-icon" style="background-color:hsl(' + hue + ',62%,46%);">' + initials + '</span>') +
            '<span class="prodi-name">' + (row.name || "-") + '</span>' +
            '<span class="deg-badge ' + level.toLowerCase() + '">' + level + '</span>' +
            '</div>' +
            '<div class="year-cell"><div class="year-val">' + fmt(prevVal) + '</div></div>' +
            '<div class="year-cell"><div class="year-val">' + fmt(currVal) + '</div><div class="year-bar-wrap"><div class="year-bar b-curr" data-w="' + bwCurr + '"></div></div><div class="year-pct">' + pct + '%</div></div>' +
            '<div class="change-cell">' + chHtml + '</div>';
        tbody.appendChild(div);
    });

    // Animate bars
    requestAnimationFrame(function () {
        setTimeout(function () {
            tbody.querySelectorAll(".year-bar").forEach(function (b) { b.style.width = b.dataset.w + "%"; });
        }, 80);
    });
}

// ── Render signifikan table ──
function renderSignifikanTable() {
    var movers = getSignifikanData();
    thead.className = "table-thead layout-signifikan";
    thead.innerHTML = '<div class="th">No</div><div class="th">Program Studi</div><div class="th th-center">DA YoY</div><div class="th th-center">DU YoY</div><div class="th th-center">Delta DU</div><div class="th th-center">Dampak</div>';

    var maxAbs = 1;
    movers.forEach(function (r) { maxAbs = Math.max(maxAbs, Math.abs(Number(r.delta_du || 0))); });
    var upC = 0, downC = 0;
    movers.forEach(function (r) { if (Number(r.delta_du) > 0) upC++; if (Number(r.delta_du) < 0) downC++; });

    document.getElementById("s-label-1").textContent = "Bergeser";
    document.getElementById("s-label-2").textContent = "Naik";
    document.getElementById("s-label-3").textContent = "Turun";
    document.getElementById("s-label-4").textContent = "Terbesar";
    animNum(document.getElementById("s-val-1"), movers.length, 900);
    animNum(document.getElementById("s-val-2"), upC, 650);
    animNum(document.getElementById("s-val-3"), downC, 650);
    animNum(document.getElementById("s-val-4"), maxAbs, 900);

    document.getElementById("count-du").textContent = (payload.top_du || []).length;
    document.getElementById("count-da").textContent = (payload.top_da || []).length;
    document.getElementById("count-sig").textContent = movers.length;
    document.getElementById("footer-note").textContent = "Diurutkan berdasarkan besaran perubahan";

    tbody.innerHTML = "";
    movers.forEach(function (row) {
        var duDelta = Number(row.delta_du || 0);
        var daYoy = Number(row.yoy_da || 0);
        var duYoy = Number(row.yoy_du || 0);
        var isUp = duDelta > 0;
        var magPct = (Math.abs(duDelta) / maxAbs) * 100;
        var absDelta = Math.abs(duDelta);
        var dampak = absDelta >= 50 ? { t: "Tinggi", c: "high" } : absDelta >= 20 ? { t: "Sedang", c: "mid" } : { t: "Rendah", c: "low" };

        var div = document.createElement("div");
        div.className = "t-row layout-signifikan " + (isUp ? "row-up" : "row-down");
        div.innerHTML =
            '<div><div class="rank-num">' + row.sigRank + '</div></div>' +
            '<div class="prodi-cell"><span class="prodi-name">' + (row.name || "-") + '</span></div>' +
            '<div class="year-cell"><span class="' + yoyCls(daYoy) + '" style="font-size:12px;font-weight:700;font-family:var(--font-heading);">' + fmtPct(daYoy) + '</span></div>' +
            '<div class="year-cell"><span class="' + yoyCls(duYoy) + '" style="font-size:12px;font-weight:700;font-family:var(--font-heading);">' + fmtPct(duYoy) + '</span></div>' +
            '<div class="mag-cell"><div class="mag-bar-wrap"><div class="mag-bar ' + (isUp ? "mb-up" : "mb-down") + '" data-w="' + magPct + '"></div></div><div class="mag-label ' + (isUp ? "ml-up" : "ml-down") + '">' + (isUp ? "+" : "") + fmt(duDelta) + '</div></div>' +
            '<div class="dampak-cell"><span class="dampak-badge ' + dampak.c + '">' + dampak.t + '</span></div>';
        tbody.appendChild(div);
    });

    requestAnimationFrame(function () {
        setTimeout(function () {
            tbody.querySelectorAll(".mag-bar").forEach(function (b) { b.style.width = b.dataset.w + "%"; });
        }, 80);
    });
}

// ── Render table dispatch ──
function renderTable() {
    if (currentTab === "perubahan") renderSignifikanChart();
    else renderDefaultTable();
    resetScroll();
}

// ── Auto-scroll ──
var sRAF = null, sPos = 0, sDir = 1, sPausedUntil = 0, sLoopId = 0, sLastTs = 0;
var SPEED_PX_PER_SEC = 24, PAUSE_MS = 2400;

function resetScroll() {
    sLoopId++;
    if (sRAF) cancelAnimationFrame(sRAF);
    sRAF = null;
    sPos = 0;
    sDir = 1;
    sPausedUntil = 0;
    sLastTs = 0;
    if (scrollWrap) scrollWrap.scrollTop = 0;
    requestAnimationFrame(function () {
        var inner = tbody;
        var needs = inner.scrollHeight > scrollWrap.clientHeight;
        scrollWrap.classList.toggle("no-fade", !needs);
        if (needs) startScroll();
    });
}

function startScroll() {
    var loopId, maxS;

    if (!scrollWrap || !tbody) return;
    loopId = sLoopId;
    maxS = tbody.scrollHeight - scrollWrap.clientHeight;
    if (maxS <= 0) return;

    function tick(ts) {
        var deltaMs;

        if (loopId !== sLoopId) return;

        if (!sLastTs) sLastTs = ts;
        deltaMs = Math.min(ts - sLastTs, 64);
        sLastTs = ts;

        if (ts >= sPausedUntil) {
            sPos += (SPEED_PX_PER_SEC * deltaMs / 1000) * sDir;

            if (sPos >= maxS) {
                sPos = maxS;
                sPausedUntil = ts + PAUSE_MS;
                sDir = -1;
            } else if (sPos <= 0) {
                sPos = 0;
                sPausedUntil = ts + PAUSE_MS;
                sDir = 1;
            }

            scrollWrap.scrollTop = sPos;
        }

        sRAF = requestAnimationFrame(tick);
    }

    sRAF = requestAnimationFrame(tick);
}

// ── Bottom ticker ──
function renderTicker(forcedNpm) {
    if (!tickerEl) return;
    var confirmed = (payload.confirmed_du_recent || []).slice(0, 10);
    
    // Detect new additions
    var prevNpms = {};
    if (previousPayload && previousPayload.confirmed_du_recent) {
        previousPayload.confirmed_du_recent.forEach(function (r) {
            if (r.npm) prevNpms[r.npm] = true;
        });
    }
    
    var hasNewAddition = false;
    var newNpmsInThisRender = [];
    if (forcedNpm) {
        newNpmsInThisRender.push(forcedNpm);
        hasNewAddition = true;
    }
    
    confirmed.forEach(function (r) {
        var isNew = (forcedNpm && r.npm === forcedNpm) || (r.npm && previousPayload && !prevNpms[r.npm]);
        if (isNew) {
            if (newNpmsInThisRender.indexOf(r.npm) === -1) {
                newNpmsInThisRender.push(r.npm);
            }
            hasNewAddition = true;
        }
    });

    var html = "";
    if (!confirmed.length) {
        html = '<div class="ticker-item">Belum ada pendaftar daftar ulang terkonfirmasi.</div>';
    } else {
        confirmed.forEach(function (r, idx) {
            var isNew = r.npm && newNpmsInThisRender.indexOf(r.npm) !== -1;
            var itemCls = "ticker-item" + (isNew ? " ticker-item-new" : "");
            var badgeHtml = isNew ? '<span class="ticker-new-badge">BARU</span>' : '';
            
            html += '<div class="' + itemCls + '">' +
                badgeHtml +
                '<span class="t-name">' + (r.name || "-") + '</span>' +
                '<span class="ticker-sep">|</span>' +
                '<span class="t-prodi">' + (r.prodi || "-") + '</span>' +
                '<span class="ticker-sep">|</span>' +
                '<span style="font-family:var(--font-heading);font-weight:600;font-size:11px;">NPM ' + (r.npm || "-") + '</span>' +
                '</div>' + (idx < confirmed.length - 1 ? '<span class="ticker-sep">&#9670;</span>' : '');
        });
    }

    var newInner = '<div class="ticker-group">' + html + '</div><div class="ticker-group" aria-hidden="true">' + html + '</div>';
    
    if (tickerEl.innerHTML !== newInner || forcedNpm) {
        tickerEl.innerHTML = newInner;
        requestAnimationFrame(function () {
            tickerEl.style.setProperty("--ticker-dur", (tickerEl.scrollWidth / 2 / 55) + "s");
        });
    }
    
    var isActualOrForcedNew = forcedNpm || (previousPayload && hasNewAddition);
    if (isActualOrForcedNew && tickerBar) {
        pulseElement(tickerBar, "ticker-bar-highlight", 2200);
    }
}

// ── Meta info ──
function renderMeta() {
    if (!payload || !payload.period) return;
    if (periodText) periodText.textContent = "Periode " + payload.period.start + " s.d. " + payload.period.end + " | Pembanding " + payload.period.prev_start + " s.d. " + payload.period.prev_end;
    if (updatedText) updatedText.textContent = payload.generated_at || "-";
}

// ── Clock ──
function updateClock() {
    if (!clockText) return;
    var n = new Date();
    clockText.textContent = n.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit", second: "2-digit" });
}

// ── Fetch latest ──
function fetchLatest() {
    if (!dataUrl) return;
    fetch(dataUrl + "?_=" + Date.now(), { cache: "no-store" })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (!json || !json.status || !json.data) return;
            previousPayload = payload;
            payload = json.data;
            // Update sideData if provided in new payload
            if (json.data.side_data) cfg.sideData = json.data.side_data;
            renderAll();
            if (liveShell) {
                liveShell.classList.remove("refresh-pulse");
                void liveShell.offsetWidth;
                liveShell.classList.add("refresh-pulse");
            }
        })
        .catch(function () { /* keep last render */ });
}

// ── Render all ──
function renderSignifikanChart() {
    var movers = getSignifikanData();
    var maxAbs = 1;
    var daUp = 0, duDown = 0;
    var topMover = null;
    var rowsHtml = "";
    var summaryHtml = "";
    var periodCurrent = payload && payload.period ? (payload.period.start + " s.d. " + payload.period.end) : "-";
    var periodPrevious = payload && payload.period ? (payload.period.prev_start + " s.d. " + payload.period.prev_end) : "-";

    thead.className = "table-thead layout-signifikan-chart";
    thead.innerHTML = '<div class="th">Grafik Bulan Ini vs Bulan Sama Tahun Lalu</div><div class="th th-center">YoY DA dan DU per Prodi</div>';

    movers.forEach(function (r) {
        var daAbs = Math.abs(Number(r.yoy_da || 0));
        var duAbs = Math.abs(Number(r.yoy_du || 0));
        var impact = Math.max(daAbs, duAbs);

        maxAbs = Math.max(maxAbs, daAbs, duAbs);
        if (Number(r.yoy_da) > 0) daUp++;
        if (Number(r.yoy_du) < 0) duDown++;
        if (!topMover || impact > topMover.impact) topMover = { name: r.name, impact: impact };
    });

    document.getElementById("s-label-1").textContent = "Prodi";
    document.getElementById("s-label-2").textContent = "DA Naik";
    document.getElementById("s-label-3").textContent = "DU Turun";
    document.getElementById("s-label-4").textContent = "Puncak";
    animNum(document.getElementById("s-val-1"), movers.length, 900);
    animNum(document.getElementById("s-val-2"), daUp, 650);
    animNum(document.getElementById("s-val-3"), duDown, 650);
    animNum(document.getElementById("s-val-4"), Math.round(maxAbs), 900);

    document.getElementById("count-du").textContent = (payload.top_du || []).length;
    document.getElementById("count-da").textContent = (payload.top_da || []).length;
    document.getElementById("count-sig").textContent = movers.length;
    document.getElementById("footer-note").textContent = "Periode aktif " + periodCurrent + " dibanding " + periodPrevious;

    if (!movers.length) {
        tbody.innerHTML = '<div class="sig-empty">Belum ada perubahan signifikan pada periode ini.</div>';
        return;
    }

    summaryHtml =
        '<div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px;padding:14px 16px;border:1px solid rgba(255,255,255,0.06);border-radius:14px;background:linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01)), radial-gradient(circle at top right, rgba(234,179,8,0.08), transparent 38%);">' +
        '<div>' +
        '<div style="font-family:var(--font-heading);font-size:16px;font-weight:700;letter-spacing:-0.3px;">Pergerakan YoY DA dan DU</div>' +
        '<div style="margin-top:4px;color:var(--text-secondary);font-size:11px;font-weight:600;">' + periodCurrent + ' dibanding ' + periodPrevious + '</div>' +
        '</div>' +
        '<div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;color:var(--text-secondary);font-size:11px;font-weight:600;">' +
        '<span style="display:inline-flex;align-items:center;gap:7px;"><span style="width:12px;height:12px;border-radius:4px;display:inline-block;background:#38bdf8;"></span>DA (bar atas)</span>' +
        '<span style="display:inline-flex;align-items:center;gap:7px;"><span style="width:12px;height:12px;border-radius:4px;display:inline-block;background:#facc15;"></span>DU (bar bawah)</span>' +
        '<span style="display:inline-flex;align-items:center;gap:7px;color:#f87171;"><span style="width:12px;height:12px;border-radius:999px;display:inline-block;background:#ef4444;"></span>Turun</span>' +
        '<span style="display:inline-flex;align-items:center;gap:7px;color:#4ade80;"><span style="width:12px;height:12px;border-radius:999px;display:inline-block;background:#22c55e;"></span>Naik</span>' +
        '<span style="display:inline-flex;align-items:center;gap:7px;"><span style="width:2px;height:12px;display:inline-block;background:rgba(255,255,255,0.7);"></span>0%</span>' +
        '</div>' +
        '<div style="margin-left:auto;min-width:170px;display:flex;justify-content:space-between;gap:8px;color:var(--text-muted);font-size:10px;font-weight:700;letter-spacing:0.4px;">' +
        '<span>-' + Number(maxAbs).toFixed(1) + '%</span><span>0%</span><span>+' + Number(maxAbs).toFixed(1) + '%</span>' +
        '</div>' +
        '</div>';

    movers.forEach(function (row, idx) {
        var daYoy = Number(row.yoy_da || 0);
        var duYoy = Number(row.yoy_du || 0);
        var daWidth = (Math.abs(daYoy) / maxAbs) * 50;
        var duWidth = (Math.abs(duYoy) / maxAbs) * 50;
        var highlight = topMover && topMover.name === row.name;
        var rowBg = highlight ? 'background:linear-gradient(90deg, rgba(234,179,8,0.05), rgba(234,179,8,0.01));border-radius:10px;padding-left:8px;padding-right:8px;' : '';
        var daLeft = daYoy >= 0 ? '50%' : (50 - daWidth) + '%';
        var duLeft = duYoy >= 0 ? '50%' : (50 - duWidth) + '%';
        var daGrad = daYoy >= 0 ? 'linear-gradient(90deg, #0ea5e9, #22c55e)' : 'linear-gradient(90deg, #ef4444, #38bdf8)';
        var duGrad = duYoy >= 0 ? 'linear-gradient(90deg, #facc15, #22c55e)' : 'linear-gradient(90deg, #ef4444, #facc15)';
        var daLabelSide = daYoy >= 0 ? 'right:-4px;transform:translate(100%,-50%);' : 'left:-4px;transform:translate(-100%,-50%);';
        var duLabelSide = duYoy >= 0 ? 'right:-4px;transform:translate(100%,-50%);' : 'left:-4px;transform:translate(-100%,-50%);';
        var daBadgeBg = daYoy >= 0 ? 'rgba(14,165,233,0.16)' : 'rgba(239,68,68,0.16)';
        var duBadgeBg = duYoy >= 0 ? 'rgba(250,204,21,0.16)' : 'rgba(239,68,68,0.16)';

        rowsHtml +=
            '<div style="display:grid;grid-template-columns:34px 220px 1fr;align-items:center;gap:14px;min-height:68px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.04);' + rowBg + '">' +
            '<div style="width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.04);color:var(--text-secondary);font-family:var(--font-heading);font-size:11px;font-weight:700;">' + (idx + 1) + '</div>' +
            '<div style="font-size:14px;font-weight:700;color:var(--text-primary);line-height:1.25;">' + (row.name || "-") + '</div>' +
            '<div style="position:relative;height:56px;border-radius:12px;background:linear-gradient(90deg, rgba(239,68,68,0.08) 0%, rgba(255,255,255,0.025) 50%, rgba(34,197,94,0.08) 100%);overflow:visible;">' +
            /* garis tengah 0% */
            '<div style="position:absolute;top:0;bottom:0;left:50%;width:2px;transform:translateX(-50%);background:rgba(255,255,255,0.55);border-radius:2px;z-index:2;"></div>' +
            /* === DA: setengah atas (top: 6px, height 10px) === */
            '<div style="position:absolute;top:8px;left:' + daLeft + ';height:10px;width:' + daWidth + '%;min-width:4px;border-radius:999px;background:' + daGrad + ';z-index:1;"></div>' +
            '<span style="position:absolute;top:4px;' + daLabelSide + 'padding:2px 8px;border-radius:999px;background:' + daBadgeBg + ';border:1px solid rgba(255,255,255,0.10);font-family:var(--font-heading);font-size:11px;font-weight:800;white-space:nowrap;color:#f8fafc;line-height:1.5;z-index:3;">DA ' + fmtPct(daYoy) + '</span>' +
            /* === DU: setengah bawah (bottom: 6px, height 10px) === */
            '<div style="position:absolute;bottom:8px;left:' + duLeft + ';height:10px;width:' + duWidth + '%;min-width:4px;border-radius:999px;background:' + duGrad + ';z-index:1;"></div>' +
            '<span style="position:absolute;bottom:4px;' + duLabelSide + 'padding:2px 8px;border-radius:999px;background:' + duBadgeBg + ';border:1px solid rgba(255,255,255,0.10);font-family:var(--font-heading);font-size:11px;font-weight:800;white-space:nowrap;color:#f8fafc;line-height:1.5;z-index:3;">DU ' + fmtPct(duYoy) + '</span>' +
            /* label sumbu */
            '<span style="position:absolute;left:4px;top:50%;transform:translateY(-50%);font-size:9px;font-weight:700;letter-spacing:0.3px;color:#f87171;">TURUN</span>' +
            '<span style="position:absolute;right:4px;top:50%;transform:translateY(-50%);font-size:9px;font-weight:700;letter-spacing:0.3px;color:#4ade80;">NAIK</span>' +
            '</div>' +
            '</div>';
    });

    tbody.innerHTML =
        '<div style="padding:20px 24px 30px;">' +
        summaryHtml +
        '<div style="display:flex;flex-direction:column;gap:12px;">' + rowsHtml + '</div>' +
        '</div>';
}

function renderAll() {
    renderSide(false);
    renderTable();
    renderTicker();
    renderMeta();
}

// ── Init ──
var storedAnimPref = getStorageFlag("pmbLiveAnimTest");
if (storedAnimPref === "1") testAnimEnabled = true;
if (animTestToggle) {
    animTestToggle.checked = testAnimEnabled;
    animTestToggle.addEventListener("change", function () {
        setTestAnimationMode(animTestToggle.checked);
    });
}
if (animTestFire) {
    animTestFire.addEventListener("click", function () {
        runSideDemoAnimation();
    });
}
if (liveShell) {
    liveShell.classList.toggle("anim-test-on", testAnimEnabled);
}

// Init Running Text Test
var storedTickerPref = getStorageFlag("pmbLiveTickerTest");
if (storedTickerPref === "1") tickerTestEnabled = true;
if (tickerTestToggle) {
    tickerTestToggle.checked = tickerTestEnabled;
    tickerTestToggle.addEventListener("change", function () {
        setTickerTestMode(tickerTestToggle.checked);
    });
}
if (tickerTestFire) {
    tickerTestFire.addEventListener("click", function () {
        runTickerDemoAnimation();
    });
}

renderAll();
updateClock();
updateTabInd();
resetAuto();
setTestAnimationMode(testAnimEnabled);
setTickerTestMode(tickerTestEnabled);

setInterval(fetchLatest, pollingMs);
setInterval(updateClock, 1000);

requestAnimationFrame(function () { requestAnimationFrame(updateTabInd); });
window.addEventListener("resize", updateTabInd);

// Keyboard nav (backward compatibility)
document.addEventListener("keydown", function (e) {
    if (e.target && (e.target.tagName === "INPUT" || e.target.tagName === "TEXTAREA")) return;
    if (e.key === "ArrowRight") { e.preventDefault(); switchTab(tabOrder[(tabOrder.indexOf(currentTab) + 1) % tabOrder.length]); }
    else if (e.key === "ArrowLeft") { e.preventDefault(); switchTab(tabOrder[(tabOrder.indexOf(currentTab) - 1 + tabOrder.length) % tabOrder.length]); }
});
}) ();
