import { useEffect } from 'react'
import { useShallow } from 'zustand/react/shallow'
import { useBoardStore } from './store'

export function useBoards() {
  const { boards, isLoading } = useBoardStore(
    useShallow((state) => ({ boards: state.boards, isLoading: state.isLoading })),
  )

  useEffect(() => {
    void useBoardStore.getState().load()
  }, [])

  return { boards, isLoading }
}
