import { create } from 'zustand'
import { devtools } from 'zustand/middleware'
import { createBoard as apiCreateBoard, deleteBoard as apiDeleteBoard, getBoards } from '../../../shared/lib/api'
import type { Board } from '../../../shared/types'

type BoardStore = {
  boards: Board[]
  isLoading: boolean
  load: () => Promise<void>
  addBoard: (title: string) => Promise<void>
  removeBoard: (boardId: number) => Promise<void>
  reset: () => void
}

export const useBoardStore = create<BoardStore>()(
  devtools(
    (set) => ({
      boards: [],
      isLoading: false,

      load: async () => {
        set({ isLoading: true })
        try {
          set({ boards: await getBoards(), isLoading: false })
        } catch {
          set({ isLoading: false })
        }
      },

      addBoard: async (title) => {
        const board = await apiCreateBoard(title, false)
        set((state) => ({ boards: [board, ...state.boards] }))
      },

      removeBoard: async (boardId) => {
        await apiDeleteBoard(boardId)
        set((state) => ({ boards: state.boards.filter((board) => board.board_id !== boardId) }))
      },

      reset: () => set({ boards: [], isLoading: false }),
    }),
    { name: 'board-store', enabled: import.meta.env.DEV },
  ),
)
