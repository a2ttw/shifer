import type { Card } from '../../types'
import { request } from './api'

export async function getCards(boardId: number, columnId?: number): Promise<Card[]> {
  const query = columnId === undefined ? `board_id=${boardId}` : `board_id=${boardId}&column_id=${columnId}`
  const data = await request<{ cards: Card[] }>(`/api/frontend/cards?${query}`)
  return data.cards
}

export function createCard(
  boardId: number,
  columnId: number,
  title: string,
  content: string | null,
  color: string | null,
): Promise<Card> {
  return request<Card>('/api/frontend/create-card', {
    method: 'POST',
    body: { board_id: boardId, column_id: columnId, title, content, color },
  })
}

export function editCard(
  boardId: number,
  cardId: number,
  title: string,
  content: string | null,
  color: string | null,
): Promise<Card> {
  return request<Card>('/api/frontend/edit-card', {
    method: 'POST',
    body: { board_id: boardId, card_id: cardId, title, content, color },
  })
}

export async function deleteCard(boardId: number, cardId: number): Promise<void> {
  await request('/api/frontend/delete-card', {
    method: 'POST',
    body: { board_id: boardId, card_id: cardId },
  })
}

export async function moveCard(
  boardId: number,
  cardId: number,
  columnId: number,
  sortIndex: number,
): Promise<void> {
  await request('/api/frontend/move-card', {
    method: 'POST',
    body: { board_id: boardId, card_id: cardId, column_id: columnId, sort_index: sortIndex },
  })
}
