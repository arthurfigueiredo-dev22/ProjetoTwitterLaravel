<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feed</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #0f172a;
            color: white;
        }

        /* NAVBAR */
        .navbar {
            background-color: #020617;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1e293b;
        }

        .navbar h2 {
            margin: 0;
            color: #38bdf8;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: black;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }

        /* CONTAINER */
        .container {
            max-width: 600px;
            margin: 30px auto;
        }

        /* POST BOX */
        .post-box {
            background-color: #020617;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #1e293b;
            margin-bottom: 20px;
        }

        textarea {
            width: 100%;
            background: transparent;
            border: none;
            resize: none;
            color: white;
            font-size: 16px;
            outline: none;
        }

        .post-btn {
            margin-top: 10px;
            background-color: #38bdf8;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        /* POSTS */
        .post {
            background-color: #020617;
            border: 1px solid #1e293b;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .post-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .post-content {
            font-size: 15px;
            color: #e2e8f0;
        }

        .username {
            font-weight: bold;
            color: #38bdf8;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>TwitterClone</h2>

    <div class="user-info">
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <span>{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn">Sair</button>
        </form>
    </div>
</div>

<div class="container">

    <div class="post-box">
        <form method="POST" action="{{ route('post.store') }}">
            @csrf
            <textarea name="content" rows="3" placeholder="Digite algo" required></textarea>
            <button class="post-btn">Postar</button>
        </form>
    </div>

    @foreach($posts as $post)
        <div class="post">
            <div class="post-header">
                <div class="avatar">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
                <span class="username">{{ $post->user->name }}</span>
            </div>

            <div class="post-content">
                {{ $post->content }}
            </div>
        </div>
    @endforeach

</div>

</body>
</html>