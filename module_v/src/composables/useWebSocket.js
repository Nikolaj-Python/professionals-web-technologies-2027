import { ref, onMounted, onUnmounted } from 'vue'

const notifications = ref([])
let socket = null
let reconnectTimer = null
let pingTimer = null

export function useWebSocket() {
  const wsUrl = import.meta.env.VITE_WS_URL || `${location.protocol === 'https:' ? 'wss' : 'ws'}://${location.hostname}:8000/ws`

  function connect() {
    if (socket && (socket.readyState === WebSocket.OPEN || socket.readyState === WebSocket.CONNECTING)) {
      return
    }

    try {
      socket = new WebSocket(wsUrl)

      socket.onopen = () => {
        console.log('[WS] connected')
        // Keep-alive ping каждые 25 сек
        pingTimer = setInterval(() => {
          if (socket?.readyState === WebSocket.OPEN) {
            socket.send('ping')
          }
        }, 25000)
      }

      socket.onmessage = (event) => {
        if (event.data === 'pong') return

        try {
          const data = JSON.parse(event.data)
          if (data.type === 'new_recipe' && data.recipe) {
            showNotification(data.recipe)
          }
        } catch (e) {
          console.warn('[WS] bad message', e)
        }
      }

      socket.onclose = () => {
        console.log('[WS] disconnected, reconnecting in 3s...')
        clearInterval(pingTimer)
        reconnectTimer = setTimeout(connect, 3000)
      }

      socket.onerror = () => {
        socket?.close()
      }
    } catch (e) {
      console.warn('[WS] cannot connect', e)
      reconnectTimer = setTimeout(connect, 5000)
    }
  }

  function showNotification(recipe) {
    const id = Date.now()
    notifications.value.push({ id, recipe })

    // Автозакрытие через 6 секунд
    setTimeout(() => {
      notifications.value = notifications.value.filter(n => n.id !== id)
    }, 6000)
  }

  function closeNotification(id) {
    notifications.value = notifications.value.filter(n => n.id !== id)
  }

  function disconnect() {
    clearTimeout(reconnectTimer)
    clearInterval(pingTimer)
    socket?.close()
    socket = null
  }

  onMounted(connect)
  onUnmounted(disconnect)

  return {
    notifications,
       closeNotification,
    connect,
    disconnect,
  }
}
