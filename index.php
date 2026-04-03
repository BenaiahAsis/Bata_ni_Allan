<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Coffee Meets | Weeks 1 - 3</title>
    <style>
        /* CSS Styling */
        :root {
            --bg-color: #fcfaf8; /* Very light warm grey/white */
            --text-main: #3e2723; /* Dark brown */
            --text-muted: #795548; /* Medium brown */
            --card-bg: #ffffff;
            --accent-line: #d7ccc8; /* Light brown for borders */
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        header {
            text-align: center;
            margin-bottom: 60px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #4e342e;
        }

        header p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .week-section {
            margin-bottom: 60px;
        }

        .week-section h2 {
            font-size: 1.8rem;
            border-bottom: 2px solid var(--accent-line);
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #5d4037;
        }

        /* CSS Grid for responsive layout */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .photo-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .photo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover; /* Keeps images looking good without stretching */
            display: block;
        }

        .photo-card p {
            padding: 15px;
            margin: 0;
            text-align: center;
            font-weight: 500;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>☕ My Coffee Meets</h1>
            <p>A visual diary of my coffee adventures from Week 1 to 3.</p>
        </header>

        <main>
            <section class="week-section">
                <h2>Week 1: The Beginning</h2>
                <div class="photo-grid">
                    
                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=week1.jpg" alt="Week 1 Coffee Meet">
                        <p>Meeting with Sarah at Downtown Cafe</p>
                    </div>

                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=week11.jpg" alt="Week 1 Coffee Meet">
                        <p>Trying the new cold brew</p>
                    </div>

                </div>
            </section>

            <section class="week-section">
                <h2>Week 2: Mid-month Catchups</h2>
                <div class="photo-grid">
                    
                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=Add+Photo+Here" alt="Week 2 Coffee Meet">
                        <p>Latte art with John</p>
                    </div>

                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=Add+Photo+Here" alt="Week 2 Coffee Meet">
                        <p>Espresso shots before work</p>
                    </div>
                    
                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=Add+Photo+Here" alt="Week 2 Coffee Meet">
                        <p>Sunny patio session</p>
                    </div>

                </div>
            </section>

            <section class="week-section">
                <h2>Week 3: Wrapping Up</h2>
                <div class="photo-grid">
                    
                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=Add+Photo+Here" alt="Week 3 Coffee Meet">
                        <p>Matcha lattes to switch it up!</p>
                    </div>

                    <div class="photo-card">
                        <img src="https://via.placeholder.com/400x300/eefeef/795548?text=Add+Photo+Here" alt="Week 3 Coffee Meet">
                        <p>Final meet of the month</p>
                    </div>

                </div>
            </section>
        </main>
    </div>

</body>
</html>