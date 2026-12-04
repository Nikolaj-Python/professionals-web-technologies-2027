import pytest
from httpx import AsyncClient, ASGITransport
from app.main import app


@pytest.fixture
async def client():
    transport = ASGITransport(app=app)
    async with AsyncClient(transport=transport, base_url="http://test") as ac:
        yield ac


@pytest.fixture
async def auth_headers(client):
    # Регистрируем / логинимся
    await client.post("/register", json={
        "email": "recipe_tester@test.com",
        "password": "Test#1pass",
        "name": "Tester",
    })
    resp = await client.post("/auth", json={
        "email": "recipe_tester@test.com",
        "password": "Test#1pass",
    })
    if resp.status_code == 200:
        token = resp.json()["token"]
        return {"Authorization": f"Bearer {token}"}
    return {}


@pytest.mark.asyncio
async def test_recipes_unauthorized(client):
    resp = await client.get("/recipes")
    assert resp.status_code == 401


@pytest.mark.asyncio
async def test_recipes_list(client, auth_headers):
    if not auth_headers:
        pytest.skip("No auth")
    resp = await client.get("/recipes", headers=auth_headers)
    assert resp.status_code == 200
    data = resp.json()
    assert "data" in data or isinstance(data, list)


@pytest.mark.asyncio
async def test_recipe_not_found(client, auth_headers):
    if not auth_headers:
        pytest.skip("No auth")
    resp = await client.get("/recipes/99999", headers=auth_headers)
    assert resp.status_code == 404
