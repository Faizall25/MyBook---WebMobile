package com.example.my_book.adapter

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ImageButton
import android.widget.ImageView
import android.widget.TextView
import androidx.recyclerview.widget.DiffUtil
import androidx.recyclerview.widget.ListAdapter
import androidx.recyclerview.widget.RecyclerView
import coil.load
import com.example.my_book.R
import com.example.my_book.data.model.Book
import com.example.my_book.util.ImageHelper

class BooksAdapter(
    private val onClick: (Book) -> Unit,
    private val onMenu: (Book, View) -> Unit
) : ListAdapter<Book, BooksAdapter.VH>(DIFF) {

    companion object {
        val DIFF = object : DiffUtil.ItemCallback<Book>() {
            override fun areItemsTheSame(a: Book, b: Book) = a.id == b.id
            override fun areContentsTheSame(a: Book, b: Book) = a == b
        }
    }

    inner class VH(view: View) : RecyclerView.ViewHolder(view) {
        private val img = view.findViewById<ImageView>(R.id.imgBook)
        private val title = view.findViewById<TextView>(R.id.tvTitle)
        private val author = view.findViewById<TextView>(R.id.tvAuthor)
        private val menu = view.findViewById<ImageButton>(R.id.btnMenu)

        fun bind(book: Book) {
            title.text = book.title
            author.text = book.author
            img.load(ImageHelper.imageUrl(book.image))
            itemView.setOnClickListener { onClick(book) }
            menu.setOnClickListener { onMenu(book, menu) }
        }
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): VH {
        val v = LayoutInflater.from(parent.context)
            .inflate(R.layout.item_book_grid, parent, false)
        return VH(v)
    }

    override fun onBindViewHolder(holder: VH, position: Int) {
        holder.bind(getItem(position))
    }
}
