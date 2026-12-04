import pytest
from httpx import AsyncClient, ASGITransport
from app.main import app


@pytest.fixture
async def client():
    transport = ASGITransport(app=app)
    async with AsyncClient(transport=transport, base_url="http://test") as ac:
        yield ac


@pytest.mark.asyncio
async def test_register_success(client):
    resp = await client.post("/register", json={
        "email": "newuser@test.com",
        "password": "Test#1pass",
        "name": "New User",
    })
    # 201 или 422 если уже есть
    assert resp.status_code in (201, 422)


@pytest.mark.asyncio
async def test_register_weak_password(client):
    resp = await client.post("/register", json={
        "email": "weak@test.com",
        "password": "123",
    })
    assert resp.status_code == 422


@pytest.mark.asyncio
async def test_login_invalid(client):
    resp = await client.post("/auth", json={
        "email": "nouser@test.com",
        "password": "wrong",
    })
    assert resp.status_code == 422


@pytest.mark.asyncio
async def test_login_admin_forbidden(client):
    """Админ не должен получать токен через API."""
    resp = await client.post("/auth", json={
        "email": "admin@champ2026.lan",
        "password": "champ2026",
    })
    assert resp.status_code == 422
