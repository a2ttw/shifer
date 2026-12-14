import { useEffect } from 'react'
import { useShallow } from 'zustand/react/shallow'
import type { Card } from '../../../shared/types'
import { useCardStore } from './store'

const EMPTY_CARDS: Card[] = []

export function useCards(boardId: number) {
  const { cards, isLoading } = useCardStore(
    useShallow((state) => ({
      cards: state.cardsByBoard[boardId] ?? EMPTY_CARDS,
      isLoading: state.isLoading,
    })),
  )

  useEffect(() => {
    void useCardStore.getState().load(boardId)
  }, [boardId])

  return { cards, isLoading }
}
