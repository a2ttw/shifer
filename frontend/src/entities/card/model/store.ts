import { create } from 'zustand'
import { devtools } from 'zustand/middleware'
import {
  createCard as apiCreateCard,
  deleteCard as apiDeleteCard,
  getCards,
  moveCard as apiMoveCard,
} from '../../../shared/lib/api'
import type { Card } from '../../../shared/types'

type CardStore = {
  cardsByBoard: Record<number, Card[]>
  isLoading: boolean
  load: (boardId: number) => Promise<void>
  addCard: (boardId: number, columnId: number, title: string) => Promise<void>
  removeCard: (boardId: number, cardId: number) => Promise<void>
  move: (boardId: number, cardId: number, columnId: number, sortIndex: number) => Promise<void>
  clearBoard: (boardId: number) => void
  reset: () => void
}

function applyMove(cards: Card[], cardId: number, columnId: number, sortIndex: number): Card[] {
  const result = cards.map((card) => ({ ...card }))
  const moving = result.find((card) => card.card_id === cardId)

  if (!moving) {
    return cards
  }

  const oldColumn = moving.column_id

  if (oldColumn === columnId) {
    const target = result
      .filter((card) => card.column_id === columnId && card.card_id !== cardId)
      .sort((a, b) => a.sort_index - b.sort_index)
    target.splice(Math.min(sortIndex, target.length), 0, moving)
    target.forEach((card, index) => {
      card.sort_index = index
    })
  } else {
    result
      .filter((card) => card.column_id === oldColumn && card.card_id !== cardId)
      .sort((a, b) => a.sort_index - b.sort_index)
      .forEach((card, index) => {
        card.sort_index = index
      })

    const target = result
      .filter((card) => card.column_id === columnId)
      .sort((a, b) => a.sort_index - b.sort_index)
    target.splice(Math.min(sortIndex, target.length), 0, moving)
    target.forEach((card, index) => {
      card.sort_index = index
    })

    moving.column_id = columnId
  }

  return result
}

export const useCardStore = create<CardStore>()(
  devtools(
    (set, get) => ({
      cardsByBoard: {},
      isLoading: false,

      load: async (boardId) => {
        set({ isLoading: true })
        try {
          const cards = await getCards(boardId)
          set((state) => ({
            cardsByBoard: { ...state.cardsByBoard, [boardId]: cards },
            isLoading: false,
          }))
        } catch {
          set({ isLoading: false })
        }
      },

      addCard: async (boardId, columnId, title) => {
        await apiCreateCard(boardId, columnId, title, null, null)
        await get().load(boardId)
      },

      removeCard: async (boardId, cardId) => {
        await apiDeleteCard(boardId, cardId)
        await get().load(boardId)
      },

      move: async (boardId, cardId, columnId, sortIndex) => {
        const snapshot = get().cardsByBoard[boardId] ?? []
        const optimistic = applyMove(snapshot, cardId, columnId, sortIndex)

        set((state) => ({ cardsByBoard: { ...state.cardsByBoard, [boardId]: optimistic } }))

        try {
          await apiMoveCard(boardId, cardId, columnId, sortIndex)
        } catch (error) {
          set((state) => ({ cardsByBoard: { ...state.cardsByBoard, [boardId]: snapshot } }))
          throw error
        }
      },

      clearBoard: (boardId) => {
        set((state) => {
          const cardsByBoard = { ...state.cardsByBoard }
          delete cardsByBoard[boardId]
          return { cardsByBoard }
        })
      },

      reset: () => set({ cardsByBoard: {}, isLoading: false }),
    }),
    { name: 'card-store', enabled: import.meta.env.DEV },
  ),
)
