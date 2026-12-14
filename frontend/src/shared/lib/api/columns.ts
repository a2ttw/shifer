import type { BoardColumn } from '../../types'
import { request } from './api'

export async function getColumns(boardId: number): Promise<BoardColumn[]> {
  const data = await request<{ board_columns: BoardColumn[] }>(
    `/api/frontend/board-columns?board_id=${boardId}`,
  )
  return data.board_columns
}

export function createColumn(boardId: number, title: string, color: string | null): Promise<BoardColumn> {
  return request<BoardColumn>('/api/frontend/create-board-column', {
    method: 'POST',
    body: { board_id: boardId, title, color },
  })
}

export function editColumn(
  boardId: number,
  columnId: number,
  title: string,
  color: string | null,
): Promise<BoardColumn> {
  return request<BoardColumn>('/api/frontend/edit-board-column', {
    method: 'POST',
    body: { board_id: boardId, column_id: columnId, title, color },
  })
}

export async function deleteColumn(boardId: number, columnId: number): Promise<void> {
  await request('/api/frontend/delete-board-column', {
    method: 'POST',
    body: { board_id: boardId, column_id: columnId },
  })
}

export async function moveColumn(
  boardId: number,
  columnId: number,
  direction: 'left' | 'right',
): Promise<void> {
  await request('/api/frontend/move-board-column', {
    method: 'POST',
    body: { board_id: boardId, column_id: columnId, direction },
  })
}
