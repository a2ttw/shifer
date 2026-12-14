import { create } from 'zustand'
import { devtools } from 'zustand/middleware'
import {
  createColumn as apiCreateColumn,
  deleteColumn as apiDeleteColumn,
  getColumns,
  moveColumn as apiMoveColumn,
} from '../../../shared/lib/api'
import type { BoardColumn } from '../../../shared/types'

type ColumnStore = {
  columnsByBoard: Record<number, BoardColumn[]>
  isLoading: boolean
  load: (boardId: number) => Promise<void>
  addColumn: (boardId: number, title: string, color: string | null) => Promise<void>
  removeColumn: (boardId: number, columnId: number) => Promise<void>
  move: (boardId: number, columnId: number, direction: 'left' | 'right') => Promise<void>
  clearBoard: (boardId: number) => void
  reset: () => void
}

export const useColumnStore = create<ColumnStore>()(
  devtools(
    (set, get) => ({
      columnsByBoard: {},
      isLoading: false,

      load: async (boardId) => {
        set({ isLoading: true })
        try {
          const columns = await getColumns(boardId)
          set((state) => ({
            columnsByBoard: { ...state.columnsByBoard, [boardId]: columns },
            isLoading: false,
          }))
        } catch {
          set({ isLoading: false })
        }
      },

      addColumn: async (boardId, title, color) => {
        await apiCreateColumn(boardId, title, color)
        await get().load(boardId)
      },

      removeColumn: async (boardId, columnId) => {
        await apiDeleteColumn(boardId, columnId)
        await get().load(boardId)
      },

      move: async (boardId, columnId, direction) => {
        await apiMoveColumn(boardId, columnId, direction)
        await get().load(boardId)
      },

      clearBoard: (boardId) => {
        set((state) => {
          const columnsByBoard = { ...state.columnsByBoard }
          delete columnsByBoard[boardId]
          return { columnsByBoard }
        })
      },

      reset: () => set({ columnsByBoard: {}, isLoading: false }),
    }),
    { name: 'column-store', enabled: import.meta.env.DEV },
  ),
)
