import type { Board } from '../../types'
import { request } from './api'

export async function getBoards(): Promise<Board[]> {
  const data = await request<{ boards: Board[] }>('/api/frontend/boards')
  return data.boards
}

export function createBoard(title: string, isPublic: boolean): Promise<Board> {
  return request<Board>('/api/frontend/create-board', {
    method: 'POST',
    body: { title, is_public: isPublic },
  })
}

export function editBoard(boardId: number, title: string, isPublic: boolean): Promise<Board> {
  return request<Board>('/api/frontend/edit-board', {
    method: 'POST',
    body: { board_id: boardId, title, is_public: isPublic },
  })
}

export async function deleteBoard(boardId: number): Promise<void> {
  await request('/api/frontend/delete-board', {
    method: 'POST',
    body: { board_id: boardId },
  })
}
