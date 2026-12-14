import { useEffect } from 'react'
import { useShallow } from 'zustand/react/shallow'
import type { BoardColumn } from '../../../shared/types'
import { useColumnStore } from './store'

const EMPTY_COLUMNS: BoardColumn[] = []

export function useColumns(boardId: number) {
  const { columns, isLoading } = useColumnStore(
    useShallow((state) => ({
      columns: state.columnsByBoard[boardId] ?? EMPTY_COLUMNS,
      isLoading: state.isLoading,
    })),
  )

  useEffect(() => {
    void useColumnStore.getState().load(boardId)
  }, [boardId])

  return { columns, isLoading }
}
