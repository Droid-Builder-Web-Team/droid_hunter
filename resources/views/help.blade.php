@extends('layouts.app')

@section('title', 'Training Manual - Droid Hunter')

@section('content')
    <div class="container">
        <div class="header">
            <h1>Training Manual</h1>
            <p>A Hunter's Guide to Data Links & Privacy</p>
        </div>

        <!-- Navigation -->
        <div style="margin-bottom: 3rem; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
            <a href="{{ route('registry.index') }}" class="btn-galactic text-decoration-none">← NAV_BACK</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 2.5rem; max-width: 700px; margin: 0 auto;">

            <!-- NFC Section -->
            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--primary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    1. What is NFC? (The Data Link)</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    <strong>NFC</strong> stands for <strong>N</strong>ear <strong>F</strong>ield
                    <strong>C</strong>ommunication. It's like a secret, invisible handshake between your phone and a droid!
                </p>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    When you bring your phone really close to a droid's scanner badge, they talk to each other using a tiny
                    radio wave. It's the exact same technology used when you pay for things with your phone by tapping it on
                    a machine. No wires, no typing—just tap and go!
                </p>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--secondary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    2. How to Enable Your Scanner</h2>
                <p style="line-height: 1.6; color: var(--text-secondary); font-style: italic;">Sometimes phones have their
                    scanners turned off to save power. Here is how to turn them on:</p>

                <h3 style="color: var(--text-primary); margin-top: 1.5rem;">🍏 iPhone (iOS)</h3>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    If you have an iPhone (iPhone XS or newer), the NFC scanner is <strong>always on automatically!</strong>
                    You don't need to press any buttons. Just hold the top edge of your iPhone near the droid's badge, and a
                    notification will drop down from the top of your screen.
                </p>

                <h3 style="color: var(--text-primary); margin-top: 1.5rem;">🤖 Android</h3>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    On Android, you might need to flip the switch:
                <ol style="line-height: 1.8; color: var(--text-primary); margin-bottom: 0;">
                    <li>Swipe down from the top of your screen to open your quick settings.</li>
                    <li>Look for the <strong>NFC</strong> icon (it looks like an 'N' or radio waves) and tap it so it lights
                        up.</li>
                    <li>If you don't see it there, open your phone's <strong>Settings</strong> app, search for "NFC", and
                        turn the switch ON.</li>
                    <li>Hold the middle-back of your phone against the droid's badge to scan!</li>
                </ol>
                </p>
            </div>

            <!-- Registry Badges Section -->
            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--secondary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    3. The Droid Registry & Badges</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    The <strong>Registry</strong> is your master list of every known droid in the sector. As you scan
                    droids, you will see colored badges appear on their registry cards:
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary); margin-bottom: 1rem;">
                    <li><strong style="color: #cd7f32;">Bronze Badge:</strong> You have successfully scanned this droid at
                        least once.</li>
                    <li><strong style="color: #c0c0c0;">Silver Badge:</strong> You have scanned this droid multiple times
                        across different events or days.</li>
                    <li><strong style="color: #ffd700;">Gold Badge:</strong> You are an elite tracker who has interacted
                        with this droid extensively!</li>
                </ul>
                <p style="line-height: 1.6; color: var(--text-primary); margin-bottom: 1rem;">
                    <strong>Local Intel:</strong> Keep an eye on the ticker box at the top of the Registry. It provides
                    real-time tracking data on the last known location of a droid spotted by the community!
                </p>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <img src="{{ asset('images/guide/registry_badges.png') }}" alt="Registry Badges Example"
                        style="max-width: 100%; border-radius: 8px; border: 1px solid var(--panel-border);">
                </div>
            </div>

            <!-- Droid Profile Section -->
            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--primary); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    4. Droid Profile Pages (The Datapad)</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    Clicking on a droid in the Registry opens its detailed <strong>Profile Page</strong>. Here you can find
                    technical specifications and background data:
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary); margin-bottom: 1rem;">
                    <li><strong>Builder Info:</strong> Learn about the Master Builder who constructed the droid.</li>
                    <li><strong>Stats & Sensors:</strong> View simulated technical data like battery levels, sensor status,
                        and component health.</li>
                    <li><strong>Build Logs:</strong> Read the backstory, technical notes, or fun facts provided by the
                        builder.</li>
                    <li><strong>Community Intel:</strong> See exactly when and where this droid was last spotted, and how
                        many other hunters have successfully scanned it.</li>
                    <li><strong>Commend & Share:</strong> Use the "Commend Builder" button to send a digital high-five to
                        the droid's creator, and hit the "Share Data Card" button to generate a sleek social media graphic
                        of your scan achievement!</li>
                </ul>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <img src="{{ asset('images/guide/droid_parts.png') }}" alt="Droid Profile Example"
                        style="max-width: 100%; border-radius: 8px; border: 1px solid var(--panel-border);">
                </div>
            </div>

            <!-- Awards & History Section -->
            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--success); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    5. Awards & Scan History</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    Your profile tracks your progress as a Hunter through the <strong>Awards</strong> and
                    <strong>History</strong> systems.
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary); margin-bottom: 1rem;">
                    <li><strong>Awards:</strong> Special achievements you unlock for reaching milestones (e.g., scanning 5
                        astromechs, participating in an event, finding rare droids).</li>
                    <li><strong>Recent History:</strong> A chronological timeline of every successful scan you've performed,
                        showing exactly when and what you found.</li>
                </ul>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <img src="{{ asset('images/guide/awards_history.png') }}" alt="Awards & History Example"
                        style="max-width: 100%; border-radius: 8px; border: 1px solid var(--panel-border);">
                </div>
            </div>

            <!-- Privacy Section -->
            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--success); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    6. Hunter Privacy (What We Store)</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    We believe in keeping your missions strictly confidential. <strong>We do not track your location, and we
                        do not use your data for marketing.</strong>
                </p>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    If you use a "Guest" account (Anonymous Envoy), we only store a random secret code in your browser
                    (called a cookie) to remember which droids you've found. We don't know who you are!
                </p>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    If you create a real account (so you don't lose your droids if you get a new phone), we only ask for an
                    <strong>email address</strong> and a <strong>nickname</strong>. That's it! We just need your email so
                    you can log back in.
                </p>
            </div>

            <div class="droid-card"
                style="text-align: left; padding: 2.5rem; clip-path: polygon(0 0, 100% 0, 100% calc(100% - 30px), calc(100% - 30px) 100%, 0 100%);">
                <h2
                    style="color: var(--danger); margin-top: 0; text-transform: uppercase; border-bottom: 1px solid var(--panel-border); padding-bottom: 0.5rem;">
                    7. Wiping Your Data (Self-Destruct)</h2>
                <p style="line-height: 1.6; color: var(--text-primary);">
                    If you want to erase all record of your hunts, it is very easy.
                </p>
                <ul style="line-height: 1.8; color: var(--text-primary); margin-bottom: 0;">
                    <li>If you are logged in, go to the <strong>PROFILE</strong> page and click the red <strong>DELETE
                            ACCOUNT</strong> button. This will instantly vaporize your account and all your scan data from
                        our database forever.</li>
                    <li>If you are playing as a Guest, simply clear your browser's cookies. Since we don't know who you are,
                        losing that cookie effectively deletes your guest account!</li>
                </ul>
            </div>

        </div>
    </div>
@endsection