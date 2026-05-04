<h1>This is Admin Dashboard</h1>
<form action="{{ route('logout') }}" method="post">
    @csrf
    <button type="submit">Logout</button>
    <a href="{{ route('categories') }}">Categories</a>
</form>
